<?php
session_start();
require_once 'database.php';

$currentPage = "Chat";

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$chatId = null;
$messages = [];
$item = null;

// Get parameters from URL
$itemId = $_GET['itemId'] ?? null;
$sellerId = $_GET['sellerId'] ?? null;
$buyerId = $_GET['buyerId'] ?? null;

// Determine if the current user is the buyer or seller
$isBuyer = ($userId == $buyerId);

if ($itemId && $sellerId && $buyerId) {
    try {
        // Find existing chat or create a new one if it doesn't exist
        $stmt = $pdo->prepare("SELECT id FROM chats WHERE item_id = ? AND buyer_id = ? AND seller_id = ?");
        $stmt->execute([$itemId, $buyerId, $sellerId]);
        $chat = $stmt->fetch();

        if ($chat) {
            $chatId = $chat['id'];
        } else {
            // No chat found, so create a new one
            $stmt = $pdo->prepare("INSERT INTO chats (item_id, buyer_id, seller_id) VALUES (?, ?, ?)");
            $stmt->execute([$itemId, $buyerId, $sellerId]);
            $chatId = $pdo->lastInsertId();
        }

        // Fetch messages for the determined chat
        $messageStmt = $pdo->prepare("SELECT * FROM messages WHERE chat_id = ? ORDER BY created_at ASC");
        $messageStmt->execute([$chatId]);
        $messages = $messageStmt->fetchAll();

        // Fetch item details to display at the top of the chat
        $itemStmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
        $itemStmt->execute([$itemId]);
        $item = $itemStmt->fetch();

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit();
    }
} else {
    // If required parameters are missing, display an error message
    echo "<div class='container mt-5'><div class='alert alert-danger'>Invalid chat. Please select a conversation from 'My Chats'.</div></div>";
    require_once 'footer.php';
    exit();
}

require_once 'header.php';
?>

<div class="container mt-5">
    <div class="d-flex align-items-center mb-4">
        <?php if ($item): ?>
            <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="me-3 rounded" style="width: 80px; height: 80px; object-fit: cover;">
        <?php endif; ?>
        <div>
            <h2>Chat about: <?php echo htmlspecialchars($item['title'] ?? 'N/A'); ?></h2>
            <p class="text-muted mb-0">Price: $<?php echo htmlspecialchars($item['price'] ?? 'N/A'); ?></p>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body" id="chat-messages" style="max-height: 500px; overflow-y: scroll;">
            <?php if (count($messages) > 0): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="message-bubble <?php echo ($message['sender_id'] == $userId) ? 'sent' : 'received'; ?>">
                        <p class="mb-0"><?php echo htmlspecialchars($message['message_text']); ?></p>
                        <small class="text-muted"><?php echo time_elapsed_string($message['created_at']); ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info text-center">Start a new conversation!</div>
            <?php endif; ?>
        </div>
    </div>
    
    <form id="chat-form" class="mt-3">
        <div class="input-group">
            <input type="hidden" name="chat_id" value="<?php echo htmlspecialchars($chatId); ?>">
            <input type="hidden" name="sender_id" value="<?php echo htmlspecialchars($userId); ?>">
            <input type="text" name="message_text" class="form-control" placeholder="Type your message..." required>
            <button class="btn btn-primary" type="submit">Send</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('chat-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);

        fetch('send_message.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Clear the input field
                form.querySelector('input[name="message_text"]').value = '';
                // Reload messages to show the new one
                fetchMessages();
            } else {
                alert('Error sending message: ' + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    });

    function fetchMessages() {
        const chatId = document.querySelector('input[name="chat_id"]').value;
        const chatMessages = document.getElementById('chat-messages');

        fetch(`get_messages.php?chat_id=${chatId}`)
            .then(response => response.json())
            .then(messages => {
                chatMessages.innerHTML = '';
                if (messages.length > 0) {
                    messages.forEach(message => {
                        const messageBubble = document.createElement('div');
                        messageBubble.classList.add('message-bubble');
                        messageBubble.classList.add(message.sender_id == <?php echo json_encode($userId); ?> ? 'sent' : 'received');
                        messageBubble.innerHTML = `<p class="mb-0">${message.message_text}</p><small class="text-muted">${message.created_at}</small>`;
                        chatMessages.appendChild(messageBubble);
                    });
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                } else {
                    chatMessages.innerHTML = `<div class="alert alert-info text-center">Start a new conversation!</div>`;
                }
            })
            .catch(error => console.error('Error fetching messages:', error));
    }

    // Poll for new messages every 3 seconds
    setInterval(fetchMessages, 3000);

    // Initial fetch to load messages when the page loads
    fetchMessages();
</script>

<?php
require_once 'footer.php';
?>

<?php
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
?>