<?php
/**
 * User Logout Page
 *
 * This script logs the user out by destroying their session and
 * redirecting them to the homepage.
 */

// Start the session to be able to access session variables
session_start();

// Unset all of the session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the homepage
header("Location: index.php");
exit;
