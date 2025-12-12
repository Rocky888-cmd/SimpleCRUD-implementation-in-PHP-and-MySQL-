<?php
// view.php - View single product
require_once 'database/config.php';
require_once 'includes/header.php';

$id = $_GET['id'] ?? 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        die("Product not found!");
    }
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<h2>Product Details</h2>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4><?php echo htmlspecialchars($product['name']); ?></h4>
    </div>
    <div class="card-body">
        <p><strong>ID:</strong> <?php echo $product['id']; ?></p>
        <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        <p><strong>Price:</strong> $<?php echo $product['price']; ?></p>
        <p><strong>Created:</strong> <?php echo $product['created_at']; ?></p>
    </div>
    <div class="card-footer">
        <a href="edit.php?id=<?php echo $product['id']; ?>" class="btn btn-warning">Edit</a>
        <a href="index.php" class="btn btn-secondary">Back to List</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>