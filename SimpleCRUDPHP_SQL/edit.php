<?php
// edit.php - Edit product
require_once 'database/config.php';
require_once 'includes/header.php';

$message = '';
$id = $_GET['id'] ?? 0;

// Fetch existing data
try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        die("Product not found!");
    }
    
    $name = $product['name'];
    $description = $product['description'];
    $price = $product['price'];
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    
    if (!empty($name) && !empty($price) && is_numeric($price)) {
        try {
            $sql = "UPDATE products SET name = :name, description = :description, price = :price WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':price' => $price,
                ':id' => $id
            ]);
            
            $message = '<div class="alert alert-success">Product updated successfully!</div>';
            
            // Refresh product data
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            $message = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Please fill all required fields!</div>';
    }
}
?>

<h2>Edit Product</h2>
<?php echo $message; ?>

<form method="POST" action="">
    <div class="mb-3">
        <label for="name" class="form-label">Product Name *</label>
        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
    </div>
    
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
    </div>
    
    <div class="mb-3">
        <label for="price" class="form-label">Price *</label>
        <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Product</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php require_once 'includes/footer.php'; ?>