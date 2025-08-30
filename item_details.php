<?php
session_start();
require_once 'database.php';

$currentPage = "Item Details";

// Redirect if no item ID is provided in the URL
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$itemId = $_GET['id'];

try {
    // Fetch item details from the database
    $stmt = $pdo->prepare("SELECT items.*, users.username AS seller_username, users.id AS seller_id FROM items JOIN users ON items.user_id = users.id WHERE items.id = ?");
    $stmt->execute([$itemId]);
    $item = $stmt->fetch();

    if (!$item) {
        // Item not found, redirect to homepage
        header('Location: index.php');
        exit();
    }
} catch (PDOException $e) {
    echo "Error fetching item details: " . $e->getMessage();
    exit();
}

require_once 'header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($item['title']); ?>">
        </div>
        <div class="col-md-6">
            <h2><?php echo htmlspecialchars($item['title']); ?></h2>
            <p class="text-success fw-bold fs-4">$<?php echo htmlspecialchars($item['price']); ?></p>
            <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
            <p><strong>Category:</strong> <?php echo htmlspecialchars($item['category']); ?></p>
            <p><strong>Seller:</strong> <?php echo htmlspecialchars($item['seller_username']); ?></p>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['user_id'] != $item['seller_id']): ?>
                    <a href="chat.php?itemId=<?php echo htmlspecialchars($item['id']); ?>&sellerId=<?php echo htmlspecialchars($item['seller_id']); ?>&buyerId=<?php echo htmlspecialchars($_SESSION['user_id']); ?>" class="btn btn-primary mt-3">Chat with Seller</a>
                <?php else: ?>
                    <p class="text-muted mt-3">This is your item.</p>
                <?php endif; ?>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary mt-3">Log in to Chat</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
require_once 'footer.php';
?>