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