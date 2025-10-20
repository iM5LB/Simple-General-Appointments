<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_log("config.php: Session started, logged_in = " . (isset($_SESSION['logged_in']) ? var_export($_SESSION['logged_in'], true) : 'not set'));

$host = 'localhost';
$dbname = 'hospital';
$username = 'root';
$password = '';

$pdo = null; // Initialize $pdo to avoid undefined variable
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    error_log("config.php: Database connection established");
} catch (PDOException $e) {
    error_log("config.php: Database connection failed: " . $e->getMessage());
}

$current_file = basename($_SERVER['PHP_SELF']);
if ($current_file !== 'login.php' && (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true)) {
    error_log("config.php: Redirecting to login.php because logged_in is false or not set and file is not login.php");
    header('Location: login.php');
    exit;
} else {
    error_log("config.php: User is logged in or on login.php, proceeding to page");
}
?>