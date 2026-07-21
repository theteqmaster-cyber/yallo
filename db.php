<?php
// db.php - Template for Supabase connection via REST API
// You will use this to save chat history and fetch it for the Parent Corner.

function getSupabaseConfig() {
    $env_path = __DIR__ . '/.env';
    $env = file_exists($env_path) ? parse_ini_file($env_path) : [];
    return [
        'url' => $env['SUPABASE_URL'] ?? '',
        'key' => $env['SUPABASE_ANON_KEY'] ?? ''
    ];
}

// Function to save chat history (Template)
function saveChatHistory($user_id, $message, $reply, $grade) {
    $config = getSupabaseConfig();
    if (!$config['url'] || !$config['key'] || $config['url'] === 'YOUR_SUPABASE_URL_HERE') return false;

    $url = $config['url'] . '/rest/v1/chat_history';
    
    $data = [
        'user_id' => $user_id, // Could be device ID or kid's name
        'message' => $message,
        'reply' => $reply,
        'grade' => $grade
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
    $response = file_get_contents($url, false, $context);
    return true;
}

// Function to get chat history for Parent Corner (Template)
function getChatHistory($user_id) {
    $config = getSupabaseConfig();
    if (!$config['url'] || !$config['key'] || $config['url'] === 'YOUR_SUPABASE_URL_HERE') return [];

    $url = $config['url'] . '/rest/v1/chat_history?user_id=eq.' . urlencode($user_id) . '&order=created_at.desc&limit=50';
    
    $options = [
        'http' => [
            'header'  => "apikey: " . $config['key'] . "\r\n" .
                         "Authorization: Bearer " . $config['key'] . "\r\n",
            'method'  => 'GET',
            'ignore_errors' => true
        ]
    ];
    $context  = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    
    return json_decode($response, true) ?: [];
}
