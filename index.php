<?php
session_start();
require_once 'database.php';

$currentPage = "Home";
$search_query = "";

try {
    // Check for a search query
    if (isset($_GET['search'])) {
        $search_query = '%' . $_GET['search'] . '%';
        $stmt = $pdo->prepare("SELECT * FROM items WHERE title LIKE ? OR description LIKE ? OR category LIKE ? ORDER BY created_at DESC");
        $stmt->execute([$search_query, $search_query, $search_query]);
    } else {
        $stmt = $pdo->query("SELECT * FROM items ORDER BY created_at DESC");
    }
    $items = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error fetching items: " . $e->getMessage();
    $items = [];
}

require_once 'header.php';
?>

<div class="container mt-5">
    <?php if (isset($_GET['search'])): ?>
        <h2>Search Results for "<?php echo htmlspecialchars($_GET['search']); ?>"</h2>
    <?php else: ?>
        <h2>Latest Listings</h2>
    <?php endif; ?>

    <?php if (count($items) > 0): ?>
        <div class="row">
            <?php foreach ($items as $item): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                            <p class="card-text text-success fw-bold">$<?php echo htmlspecialchars($item['price']); ?></p>
                            <a href="item_details.php?id=<?php echo htmlspecialchars($item['id']); ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No items found.</p>
    <?php endif; ?>
</div>

<?php
require_once 'footer.php';
?>
