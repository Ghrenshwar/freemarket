<?php
session_start();
require_once 'database.php';

// Check if user is logged in and an item ID is provided
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header('Location: my_listings.php?message=' . urlencode('Invalid request.'));
    exit;
}

$userId = $_SESSION['user_id'];
$itemId = $_GET['id'];

try {
    // First, get the image path to delete the file from the server
    $stmt = $pdo->prepare("SELECT image_path FROM items WHERE id = ? AND user_id = ?");
    $stmt->execute([$itemId, $userId]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        // Delete the image file from the server
        $imagePath = 'uploads/' . $item['image_path'];
        if (file_exists($imagePath) && !is_dir($imagePath)) {
            unlink($imagePath);
        }

        // Now, delete the item from the database
        $stmt = $pdo->prepare("DELETE FROM items WHERE id = ? AND user_id = ?");
        $stmt->execute([$itemId, $userId]);
        
        $message = "Item deleted successfully.";
    } else {
        $message = "Item not found or you don't have permission to delete it.";
    }

    header('Location: my_listings.php?message=' . urlencode($message));
    exit;

} catch (PDOException $e) {
    header('Location: my_listings.php?message=' . urlencode('Error deleting item: ' . $e->getMessage()));
    exit;
}
