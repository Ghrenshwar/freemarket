<?php
/**
 * Database connection file using PDO for secure connections.
 * This file should be included at the top of any script
 * that needs to interact with the database.
 */

$host = 'localhost';
$dbname = 'freemarket_db';
$username = 'root'; // Default XAMPP/WAMP username
$password = '';     // Default XAMPP/WAMP password

try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Set PDO error mode to exception for better error handling
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // If the connection fails, terminate the script and show an error
    die("Could not connect to the database: " . $e->getMessage());
}
