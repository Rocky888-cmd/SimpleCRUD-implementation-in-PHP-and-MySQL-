<?php
// create.php - Add new product
require_once 'database/config.php';
require_once 'includes/header.php';

$message = '';
$name = $description = $price = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    
    // Validation
    if (!empty($name) && !empty($price) && is_numeric($price)) {
        try {
            $sql = "INSERT INTO products (name, description, price) VALUES (:name, :description, :price)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':price' => $price
            ]);
            
            $message = '<div class="alert alert-success">Product added successfully!</div>';
            // Clear form
            $name = $description = $price = '';
        } catch(PDOException $e) {
            $message = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Please fill all required fields correctly!</div>';
    }
}
?>

<h2>Add New Product</h2>
<?php echo $message; ?>

<form method="POST" action="">
    <div class="mb-3">
        <label for="name" class="form-label">Product Name *</label>
        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
    </div>
    
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($description); ?></textarea>
    </div>
    
    <div class="mb-3">
        <label for="price" class="form-label">Price *</label>
        <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($price); ?>" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Add Product</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php require_once 'includes/footer.php'; ?>