# **Complete Guide: Building a CRUD Website with PHP & MySQL (Offline)**

## **📦 What You Need First (Requirements)**

### **1. Install Required Software:**

**Option A: XAMPP (Recommended for Beginners)**
- Download: [https://www.apachefriends.org](https://www.apachefriends.org)
- One-click install includes: Apache (web server), MySQL (database), PHP

**Option B: WAMP (Windows) / MAMP (Mac)**
- Similar to XAMPP, just different packaging

**Option C: Manual Setup**
- Install PHP, MySQL, and Apache separately (more complex)

### **2. VS Code Extensions (Recommended):**
- **PHP Intelephense** (PHP auto-complete)
- **MySQL** (Database management)
- **Live Server** (Optional, but useful)
- **Prettier** (Code formatting)

---

## **📁 Project File Structure**

```
your-project-folder/
│
├── 📂 database/
│   ├── config.php          # Database connection
│   └── init.sql           # SQL to create database/tables
│
├── 📂 includes/
│   ├── header.php         # Common header
│   ├── footer.php         # Common footer
│   └── functions.php      # Helper functions
│
├── 📂 css/
│   └── style.css          # Your styles
│
├── 📂 js/
│   └── script.js          # Your JavaScript
│
├── 📂 images/             # Store images
│
├── index.php              # List all records (READ)
├── create.php             # Create new record
├── edit.php               # Edit existing record
├── delete.php             # Delete record
├── view.php               # View single record
│
└── README.md              # Project documentation
```

---

## **🚀 Step-by-Step Setup Guide**

### **Step 1: Install and Start XAMPP**
1. Install XAMPP (choose default settings)
2. Open XAMPP Control Panel
3. Click "Start" for **Apache** and **MySQL**
4. **Verify it's working:** Open browser → Go to `http://localhost`

### **Step 2: Create Your Project Folder**
1. Go to XAMPP installation folder → `htdocs` (usually `C:\xampp\htdocs`)
2. Create new folder: `php-crud-project`

### **Step 3: Database Setup**
1. Open browser → Go to `http://localhost/phpmyadmin`
2. Click "New" (left sidebar)
3. Database name: `crud_app`
4. Click "Create"
5. Click on `crud_app` database → Click "SQL" tab
6. Paste this SQL and click "Go":

```sql
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO products (name, description, price) VALUES
('Laptop', 'Gaming laptop with RTX 4090', 1499.99),
('Mouse', 'Wireless gaming mouse', 59.99),
('Keyboard', 'Mechanical RGB keyboard', 89.99);
```

---

## **📄 Create the Actual Files**

### **1. First: Create `database/config.php`**
```php
<?php
// database/config.php
$host = 'localhost';
$dbname = 'crud_app';
$username = 'root';
$password = ''; // Default XAMPP password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Database connected successfully!"; // Remove comment for testing
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
```

### **2. Create `includes/header.php`**
```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP CRUD Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Product Manager</a>
            <div class="navbar-nav">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="create.php">Add Product</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
```

### **3. Create `includes/footer.php`**
```php
    </div>
    
    <footer class="mt-5 py-3 bg-light">
        <div class="container text-center">
            <p>PHP CRUD Application © <?php echo date('Y'); ?></p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
```

### **4. Create `index.php` (READ Operation)**
```php
<?php
// index.php - List all products
require_once 'database/config.php';
require_once 'includes/header.php';
?>

<h2>Product List</h2>
<a href="create.php" class="btn btn-primary mb-3">Add New Product</a>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['name']}</td>";
                echo "<td>" . substr($row['description'], 0, 50) . "...</td>";
                echo "<td>\${$row['price']}</td>";
                echo "<td>{$row['created_at']}</td>";
                echo "<td>
                        <a href='view.php?id={$row['id']}' class='btn btn-sm btn-info'>View</a>
                        <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                        <a href='delete.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } catch(PDOException $e) {
            echo "<tr><td colspan='6' class='text-center text-danger'>Error: " . $e->getMessage() . "</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php require_once 'includes/footer.php'; ?>
```

### **5. Create `create.php` (CREATE Operation)**
```php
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
```

### **6. Create `edit.php` (UPDATE Operation)**
```php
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
```

### **7. Create `delete.php` (DELETE Operation)**
```php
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
```

### **8. Create `view.php` (View Single Record)**
```php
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
```

### **9. Create `css/style.css`**
```css
/* css/style.css */
body {
    background-color: #f8f9fa;
}

.container {
    max-width: 1200px;
}

.table th {
    font-weight: 600;
}

.card {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: none;
}

.navbar-brand {
    font-weight: bold;
    font-size: 1.5rem;
}

footer {
    margin-top: 50px;
    border-top: 1px solid #dee2e6;
}

.btn {
    margin-right: 5px;
}
```

### **10. Create `js/script.js`**
```javascript
// js/script.js - Optional JavaScript enhancements
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const fade = new bootstrap.Alert(alert);
            fade.close();
        });
    }, 5000);
    
    // Confirm before delete (additional to inline onclick)
    const deleteButtons = document.querySelectorAll('a.btn-danger');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });
});
```

---

## **✅ How to Run Your Project**

1. **Start XAMPP:**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL**

2. **Navigate to your project:**
   - Open browser
   - Go to: `http://localhost/php-crud-project/index.php`

3. **Test CRUD operations:**
   - **Create:** Click "Add New Product" → Fill form → Submit
   - **Read:** See list on homepage
   - **Update:** Click "Edit" → Modify → Update
   - **Delete:** Click "Delete" → Confirm

---

## **🐛 Troubleshooting Common Issues**

| Problem | Solution |
|---------|----------|
| "Connection failed" | Check if MySQL is running in XAMPP |
| Page shows PHP code | Make sure PHP is installed and Apache is running |
| "Access denied" for database | Check `config.php` - default XAMPP username: `root`, password: `''` (empty) |
| File not found | Check if files are in `htdocs/your-folder-name/` |
| Form not submitting | Check if form has `method="POST"` |

---

## **🔧 Testing Your Setup**

Create a test file `test.php` in your project root:

```php
<?php
phpinfo();
?>
```

Visit `http://localhost/php-crud-project/test.php` - you should see PHP information page.

---

## **📚 Quick Reference Commands**

### **In VS Code Terminal (if you need):**
```bash
# Navigate to your project
cd c:/xampp/htdocs/php-crud-project

# Start PHP built-in server (alternative to XAMPP)
php -S localhost:8000
# Then visit: http://localhost:8000
```

---

## **🎯 Next Steps After This Works:**

1. **Add user authentication** (login/logout)
2. **Add image upload** for products
3. **Implement search functionality**
4. **Add pagination** for product list
5. **Create API endpoints** for front-end frameworks

**Tip:** Keep XAMPP running while developing. Your changes in VS Code will be visible immediately when you refresh the browser.

---

You now have a complete, working CRUD application! All operations should work perfectly. Start with this basic structure, then expand features as you learn more. The beauty is everything runs **completely offline** on your machine! 🎉