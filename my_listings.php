<?php
session_start();
require_once 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$listings = [];
$message = '';

// Check for a message from other pages (like edit_item.php or delete_item.php)
if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
}

try {
    // Fetch all listings for the logged-in user
    $stmt = $pdo->prepare("SELECT * FROM items WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    $listings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching listings: " . $e->getMessage());
}

$currentPage = "My Listings";
require_once 'header.php';
?>

<div class="container mt-5">
    <h2>My Listings</h2>
    <?php if ($message): ?>
        <div class="alert alert-info mt-3"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="d-flex justify-content-end mb-3">
        <a href="post_item.php" class="btn btn-success">Post a New Item</a>
    </div>

    <?php if (count($listings) > 0): ?>
        <ul class="list-group">
            <?php foreach ($listings as $listing): ?>
                <li class="list-group-item d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <?php
                        $imagePath = 'uploads/' . htmlspecialchars($listing['image_path']);
                        if (!file_exists($imagePath) || is_dir($imagePath)) {
                            $imagePath = 'https://via.placeholder.com/100x100.png?text=No+Image';
                        }
                        ?>
                        <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($listing['title']); ?>" class="img-thumbnail me-3" style="width: 100px; height: 100px; object-fit: cover;">
                        <div>
                            <h5>
                                <a href="item_details.php?id=<?php echo htmlspecialchars($listing['id']); ?>">
                                    <?php echo htmlspecialchars($listing['title']); ?>
                                </a>
                                <?php if ($listing['is_sold']): ?>
                                    <span class="badge bg-danger ms-2">Sold</span>
                                <?php endif; ?>
                            </h5>
                            <p class="mb-1 text-muted">$<?php echo htmlspecialchars(number_format($listing['price'], 2)); ?></p>
                            <small class="text-muted">Posted on <?php echo date("M j, Y", strtotime($listing['created_at'])); ?></small>
                        </div>
                    </div>
                    <div>
                        <a href="edit_item.php?id=<?php echo htmlspecialchars($listing['id']); ?>" class="btn btn-sm btn-primary me-2">Edit</a>
                        <a href="delete_item.php?id=<?php echo htmlspecialchars($listing['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <div class="alert alert-info">You have not posted any items yet.</div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
