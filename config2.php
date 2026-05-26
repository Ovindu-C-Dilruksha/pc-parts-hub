<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$host = 'sql123.infinityfree.com'; // ඔයාට දෙන host name එක
$dbname = 'if0_12345678_xyz';      // ඔයාගේ database name එක
$username = 'if0_12345678';        // ඔයාගේ database username එක
$password = 'YourStrongPassword';  // ඔයා දාපු database password එක



try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Site URL (change if needed)
define('SITE_URL', 'http://localhost/computer_parts_store/');

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function redirect($url) {
    header("Location: $url");
    exit;
}
?>