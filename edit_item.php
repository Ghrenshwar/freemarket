<?php
session_start();
require_once 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$message = '';
$item = null;

// Handle form submission for updating the item
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $itemId = $_POST['item_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $isSold = isset($_POST['is_sold']) ? 1 : 0; // Checkbox value

    // Validate inputs
    if (empty($title) || empty($description) || empty($price)) {
        $message = "Please fill in all required fields.";
    } else {
        try {
            // Update the item in the database
            $stmt = $pdo->prepare("UPDATE items SET title = ?, description = ?, price = ?, is_sold = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$title, $description, $price, $isSold, $itemId, $userId]);
            
            $message = "Item updated successfully!";
            header("Location: my_listings.php?message=" . urlencode($message));
            exit;
        } catch (PDOException $e) {
            $message = "Error updating item: " . $e->getMessage();
        }
    }
}

// Fetch the item details to pre-populate the form
if (isset($_GET['id'])) {
    $itemId = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ? AND user_id = ?");
        $stmt->execute([$itemId, $userId]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {
            die("Item not found or you don't have permission to edit it.");
        }
    } catch (PDOException $e) {
        die("Error fetching item: " . $e->getMessage());
    }
} else {
    die("No item ID provided.");
}
?>

<?php require_once 'header.php'; ?>

<div class="container mt-5">
    <h2>Edit Listing</h2>
    <?php if ($message): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <form action="edit_item.php" method="POST">
        <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($item['id']); ?>">
        
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($item['title']); ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="5" required><?php echo htmlspecialchars($item['description']); ?></textarea>
        </div>
        
        <div class="mb-3">
            <label for="price" class="form-label">Price ($)</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($item['price']); ?>" required>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="is_sold" name="is_sold" <?php echo $item['is_sold'] ? 'checked' : ''; ?>>
            <label class="form-check-label" for="is_sold">
                Mark as Sold
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Update Listing</button>
        <a href="my_listings.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once 'footer.php'; ?>
