<?php
// api/db.php - Supabase connection via REST API & Vercel Env support

function getEnvVar($key, $default = '') {
    // 1. Check environment variables (Vercel deployment)
    $val = getenv($key);
    if ($val !== false && $val !== '') return $val;
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') return $_ENV[$key];
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') return $_SERVER[$key];

    // 2. Check local .env file in root directory (Local development)
    $env_path = __DIR__ . '/../.env';
    if (file_exists($env_path)) {
        $env = parse_ini_file($env_path);
        if (!empty($env[$key])) {
            return $env[$key];
        }
    }
    
    // Check local .env in current directory
    $env_path_curr = __DIR__ . '/.env';
    if (file_exists($env_path_curr)) {
        $env = parse_ini_file($env_path_curr);
        if (!empty($env[$key])) {
            return $env[$key];
        }
    }

    return $default;
}

function getSupabaseConfig() {
    return [
        'url' => getEnvVar('SUPABASE_URL'),
        'key' => getEnvVar('SUPABASE_ANON_KEY')
    ];
}

// Function to save chat history
function saveChatHistory($user_id, $message, $reply, $grade) {
    $config = getSupabaseConfig();
    if (!$config['url'] || !$config['key'] || $config['url'] === 'YOUR_SUPABASE_URL_HERE') return false;

    $url = rtrim($config['url'], '/') . '/rest/v1/chat_history';
    
    $data = [
        'user_id' => $user_id,
        'message' => $message,
        'reply' => $reply,
        'grade' => (int)$grade
    ];

    $options = [
        'http' => [
            'header'  => "Content-Type: application/json\r\n" .
                         "apikey: " . $config['key'] . "\r\n" .
                         "Authorization: Bearer " . $config['key'] . "\r\n" .
                         "Prefer: return=minimal\r\n",
            'method'  => 'POST',
            'content' => json_encode($data),
            'ignore_errors' => true
        ]
    ];
    $context  = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);
    return true;
}

// Function to get chat history for Parent Corner
function getChatHistory($user_id) {
    $config = getSupabaseConfig();
    if (!$config['url'] || !$config['key'] || $config['url'] === 'YOUR_SUPABASE_URL_HERE') return [];

    $url = rtrim($config['url'], '/') . '/rest/v1/chat_history?user_id=eq.' . urlencode($user_id) . '&order=created_at.desc&limit=50';
    
    $options = [
        'http' => [
            'header'  => "apikey: " . $config['key'] . "\r\n" .
                         "Authorization: Bearer " . $config['key'] . "\r\n",
            'method'  => 'GET',
            'ignore_errors' => true
        ]
    ];
    $context  = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);
    
    return json_decode($response, true) ?: [];
}
