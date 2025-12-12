<?php
// delete.php - Delete product
require_once 'database/config.php';

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        
        // Redirect with success message
        header("Location: index.php?message=Product+deleted+successfully");
        exit();
    } catch(PDOException $e) {
        header("Location: index.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    header("Location: index.php?error=Invalid+product+ID");
    exit();
}
?>