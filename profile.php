<?php
session_start();
require_once 'database.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$user = null;
$itemCount = 0;
$chatCount = 0;

try {
    // Fetch user details
    $stmt = $pdo->prepare("SELECT username, email FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Count the user's listings
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM items WHERE user_id = ?");
    $stmt->execute([$userId]);
    $itemCount = $stmt->fetchColumn();

    // Count the user's active chats (as either a buyer or a seller)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM chats WHERE buyer_id = ? OR seller_id = ?");
    $stmt->execute([$userId, $userId]);
    $chatCount = $stmt->fetchColumn();

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

$currentPage = "Profile";
require_once 'header.php';
?>

<div class="container mt-5">
    <h2>Your Profile</h2>
    
    <?php if ($user): ?>
    <div class="card my-4">
        <div class="card-body">
            <h5 class="card-title">Account Information</h5>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        </div>
    </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Your Listings</h5>
                    <p class="card-text">You have **<?php echo $itemCount; ?>** items posted for sale.</p>
                    <a href="my_listings.php" class="btn btn-primary">View My Listings</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Your Chats</h5>
                    <p class="card-text">You have **<?php echo $chatCount; ?>** active conversations.</p>
                    <a href="my_chats.php" class="btn btn-primary">View My Chats</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
