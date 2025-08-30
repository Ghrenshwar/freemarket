<?php
session_start();
require_once 'database.php';

$currentPage = "My Chats";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];

try {
    // Fetch all chats where the user is either the sender or the receiver
    $stmt = $pdo->prepare("
        SELECT 
            c.*, 
            i.title AS item_title, 
            s.username AS seller_username,
            b.username AS buyer_username
        FROM chats c
        JOIN items i ON c.item_id = i.id
        JOIN users s ON c.seller_id = s.id
        JOIN users b ON c.buyer_id = b.id
        WHERE c.buyer_id = ? OR c.seller_id = ?
        ORDER BY c.created_at DESC
    ");
    $stmt->execute([$userId, $userId]);
    $chats = $stmt->fetchAll();

} catch (PDOException $e) {
    echo "Error fetching chats: " . $e->getMessage();
    exit();
}

require_once 'header.php';
?>

<div class="container mt-5">
    <h2>My Chats</h2>
    <p>Conversations you've started or have been part of.</p>
    
    <?php if (count($chats) > 0): ?>
        <div class="list-group">
            <?php foreach ($chats as $chat): ?>
                <?php
                $isBuyer = ($chat['buyer_id'] == $userId);
                $otherUser = $isBuyer ? $chat['seller_username'] : $chat['buyer_username'];
                ?>
                <a href="chat.php?itemId=<?php echo htmlspecialchars($chat['item_id']); ?>&sellerId=<?php echo htmlspecialchars($chat['seller_id']); ?>&buyerId=<?php echo htmlspecialchars($chat['buyer_id']); ?>" class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">Conversation about: <?php echo htmlspecialchars($chat['item_title']); ?></h5>
                        <small><?php echo time_elapsed_string($chat['created_at']); ?></small>
                    </div>
                    <p class="mb-1">
                        <?php if ($isBuyer): ?>
                            You started a conversation with <?php echo htmlspecialchars($otherUser); ?>.
                        <?php else: ?>
                            <?php echo htmlspecialchars($otherUser); ?> started a conversation with you.
                        <?php endif; ?>
                    </p>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info" role="alert">
            You have no active conversations.
        </div>
    <?php endif; ?>
</div>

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
