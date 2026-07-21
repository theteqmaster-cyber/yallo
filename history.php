<?php
// history.php - Fetches chat history from Supabase
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$user_id = $_GET['user_id'] ?? '';
if (!$user_id) {
    echo json_encode(['error' => 'User ID required']);
    exit;
}

$history = getChatHistory($user_id);
echo json_encode($history);
