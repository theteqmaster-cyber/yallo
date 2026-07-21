<?php
// chat.php - Handles communication with Groq API

// Load .env securely
$env_path = __DIR__ . '/.env';
$env = file_exists($env_path) ? parse_ini_file($env_path) : [];
$groq_api_key = $env['GROQ_API_KEY'] ?? '';

if (!$groq_api_key) {
    echo json_encode(['error' => 'API Key missing']);
    exit;
}

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$message = $data['message'] ?? '';
$grade = $data['grade'] ?? '3';

if (!$message) {
    echo json_encode(['error' => 'Message is required']);
    exit;
}

$system_prompt = "You are Yallo, a friendly, safe, and educational AI learning buddy for kids. " .
    "The user is a Grade $grade student. " .
    "Keep answers simple, encouraging, and easy to understand for a Grade $grade level. " .
    "IMPORTANT: Whenever possible, ground your examples, stories, and explanations in realistic Zimbabwean and African contexts (e.g. using local cities like Harare or Bulawayo, landmarks like Victoria Falls, local wildlife, sadza, or local community setups). Don't be too strict, but prioritize local context. " .
    "Use emojis to make it fun. Do not respond to inappropriate, violent, or harmful questions (gently pivot to something educational). " .
    "Cultivate curiosity by occasionally asking a related fun question at the end. " .
    "Keep responses relatively short so they are easy to read on mobile screens.";

$payload = [
    "model" => "llama-3.1-8b-instant", // Fast and good for chat
    "messages" => [
        ["role" => "system", "content" => $system_prompt],
        ["role" => "user", "content" => $message]
    ],
    "temperature" => 0.7,
    "max_tokens" => 500
];

$options = [
    'http' => [
        'header'  => "Content-Type: application/json\r\n" .
                     "Authorization: Bearer " . $groq_api_key . "\r\n",
        'method'  => 'POST',
        'content' => json_encode($payload),
        'ignore_errors' => true
    ]
];
$context  = stream_context_create($options);
$response = file_get_contents('https://api.groq.com/openai/v1/chat/completions', false, $context);

if ($response === false) {
    echo json_encode(['error' => 'API request failed']);
    exit;
}

$result = json_decode($response, true);
$reply = $result['choices'][0]['message']['content'] ?? "Oops, my brain got a bit mixed up. Can you ask me again?";

// Save to Supabase database
require_once __DIR__ . '/db.php';
$kid_name = $data['name'] ?? 'Unknown';
saveChatHistory($kid_name, $message, $reply, $grade);

echo json_encode(['reply' => $reply]);
