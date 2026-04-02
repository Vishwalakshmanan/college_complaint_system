<?php
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'college_complaints';
$username = 'root'; // Default XAMPP MySQL user
$password = ''; // Default XAMPP MySQL password (empty)

// Create connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Helper functions
function isLoggedIn($type = null) {
    if (!isset($_SESSION['user_type'])) return false;
    if ($type && $_SESSION['user_type'] !== $type) return false;
    return true;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
?>

