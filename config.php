<?php
// Database connection and session setup.
session_start();

$host = "localhost";
$dbname = "library_management";
$username = "root";
$password = ""; // Change this if your MySQL root account has a password.

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die("Database connection failed. Check config.php and run install.php.");
}

function require_librarian(): void {
    if (empty($_SESSION["librarian_id"])) {
        header("Location: login.php");
        exit;
    }
}
function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
