<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode([
        'success' => false,
        'message' => 'Please log in first'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request'
    ]);
    exit;
}

// Validate CSRF token
if (!isset($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid CSRF token.'
    ]);
    exit;
}

$messageId = (int)($_POST['message_id'] ?? 0);

include 'db.php';
$db = new Database();

// Check if message belongs to user (both sender and receiver can delete)
$existingMessage = $db->select(
    'messages',
    '*',
    'id = ? AND (sender_id = ? OR receiver_id = ?)',
    [$messageId, $_SESSION['user']['id'], $_SESSION['user']['id']]
);

if (empty($existingMessage)) {
    echo json_encode(['success' => false, 'message' => 'Message not found.']);
    exit;
}

// Delete message
$deleted = $db->delete('messages', 'id = ?', [$messageId]);

if ($deleted) {
    // Remove the attached file from disk, if any
    $filePath = $existingMessage[0]['file_path'] ?? null;
    if ($filePath && is_file($filePath)) {
        unlink($filePath);
    }

    echo json_encode([
        'success' => true,
        'message' => 'Message deleted'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Something went wrong'
    ]);
}
