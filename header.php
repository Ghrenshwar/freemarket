<?php
// Note: session_start() must be called on every page that uses sessions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ol | <?php echo htmlspecialchars($currentPage); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 960px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Ol</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentPage == 'Home') ? 'active' : ''; ?>" aria-current="page" href="index.php">Home</a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <?php if ($isLoggedIn): ?>
          <li class="nav-item">
            <a class="nav-link <?php echo ($currentPage == 'Post Item') ? 'active' : ''; ?>" href="post_item.php">Post an Item</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($currentPage == 'My Listings') ? 'active' : ''; ?>" href="my_listings.php">My Listings</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($currentPage == 'My Chats') ? 'active' : ''; ?>" href="my_chats.php">My Chats</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="profile.php">Profile</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link <?php echo ($currentPage == 'Register') ? 'active' : ''; ?>" href="register.php">Register</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($currentPage == 'Login') ? 'active' : ''; ?>" href="login.php">Login</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
