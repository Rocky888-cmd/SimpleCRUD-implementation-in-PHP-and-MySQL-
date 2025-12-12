<?php
// database/config.php
$host = 'localhost';
$dbname = 'crud_app';
$username = 'root';
$password = ''; // Default XAMPP password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database connected successfully!"; // Remove comment for testing
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>