<?php
session_start();
require_once 'database.php';

header('Content-Type: application/json');

$response = ['success' => false, 'error' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['error'] = 'Invalid request method.';
    echo json_encode($response);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    $response['error'] = 'User not logged in.';
    echo json_encode($response);
    exit;
}

$chatId = $_POST['chat_id'] ?? null;
$messageText = $_POST['message_text'] ?? '';
$senderId = $_SESSION['user_id'];

if (!$chatId || empty($messageText)) {
    $response['error'] = 'Chat ID and message text are required.';
    echo json_encode($response);
    exit;
}

try {
    // Validate that the sender is a participant in the chat
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM chats WHERE id = ? AND (buyer_id = ? OR seller_id = ?)");
    $stmt->execute([$chatId, $senderId, $senderId]);
    if ($stmt->fetchColumn() === 0) {
        $response['error'] = 'Invalid chat ID or user not a participant.';
        echo json_encode($response);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO messages (chat_id, sender_id, message_text) VALUES (?, ?, ?)");
    if ($stmt->execute([$chatId, $senderId, $messageText])) {
        $response['success'] = true;
    } else {
        $response['error'] = 'Failed to save message.';
    }
} catch (PDOException $e) {
    $response['error'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
?>
