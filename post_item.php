<?php
session_start();
require_once 'database.php';

$currentPage = "Post an Item";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$message = '';
$messageClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $category = trim($_POST['category']);

    if (empty($title) || empty($description) || empty($price) || empty($category)) {
        $message = "All fields are required.";
        $messageClass = "alert-danger";
    } elseif (!is_numeric($price) || $price <= 0) {
        $message = "Please enter a valid price.";
        $messageClass = "alert-danger";
    } else {
        $imagePath = '';
        if (isset($_FILES['itemImage']) && $_FILES['itemImage']['error'] === UPLOAD_ERR_OK) {
            $imageTmpPath = $_FILES['itemImage']['tmp_name'];
            $imageName = basename($_FILES['itemImage']['name']);
            $uploadDir = 'uploads/';
            
            // Generate a unique file name to prevent conflicts
            $uniqueFileName = uniqid() . '_' . $imageName;
            $destination = $uploadDir . $uniqueFileName;
            
            // Check if the uploads directory exists, and create it if not
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Move the file from temp directory to the uploads folder
            if (move_uploaded_file($imageTmpPath, $destination)) {
                $imagePath = $destination;
            } else {
                $message = "Error uploading file.";
                $messageClass = "alert-danger";
            }
        }

        if (empty($message)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO items (user_id, title, description, price, category, image_path) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$userId, $title, $description, $price, $category, $imagePath]);
                $message = "Item posted successfully!";
                $messageClass = "alert-success";
            } catch (PDOException $e) {
                $message = "Error posting item: " . $e->getMessage();
                $messageClass = "alert-danger";
            }
        }
    }
}

require_once 'header.php';
?>

<div class="container mt-5">
    <h2>Post a New Item</h2>
    
    <?php if ($message): ?>
        <div class="alert <?php echo $messageClass; ?>" role="alert">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form action="post_item.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control" id="price" name="price" step="0.01" required>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <input type="text" class="form-control" id="category" name="category" required>
        </div>
        <div class="mb-3">
            <label for="itemImage" class="form-label">Image</label>
            <input type="file" class="form-control" id="itemImage" name="itemImage" required>
        </div>
        <button type="submit" class="btn btn-primary">Post Item</button>
    </form>
</div>

<?php require_once 'footer.php'; ?>
