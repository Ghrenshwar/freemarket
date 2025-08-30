<?php
session_start();
require_once 'database.php';

header('Content-Type: application/json');

$response = [];
$chatId = $_GET['chat_id'] ?? null;

if (!$chatId) {
    echo json_encode(['error' => 'Chat ID not provided.']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in.']);
    exit;
}

try {
    // Validate that the user is a participant in the chat
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM chats WHERE id = ? AND (buyer_id = ? OR seller_id = ?)");
    $stmt->execute([$chatId, $_SESSION['user_id'], $_SESSION['user_id']]);
    if ($stmt->fetchColumn() === 0) {
        echo json_encode(['error' => 'Invalid chat ID or user not a participant.']);
        exit;
    }

    // Fetch messages for the given chat ID
    $stmt = $pdo->prepare("SELECT m.message_text, m.created_at, u.username, m.sender_id FROM messages m JOIN users u ON m.sender_id = u.id WHERE m.chat_id = ? ORDER BY m.created_at ASC");
    $stmt->execute([$chatId]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($messages);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
