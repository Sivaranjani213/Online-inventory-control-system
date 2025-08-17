<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Create Product
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $model = $_POST['model'];
    $brand = $_POST['brand'];
    $unit = $_POST['unit'];
    $rate = $_POST['rate'];
    $gst = $_POST['gst'];

    $stmt = $pdo->prepare("INSERT INTO products (name, model, brand, unit, rate, gst) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $model, $brand, $unit, $rate, $gst]);
}

// Read Products
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Update Product
if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $name = $_POST['name $model = $_POST['model'];
    $brand = $_POST['brand'];
    $unit = $_POST['unit'];
    $rate = $_POST['rate'];
    $gst = $_POST['gst'];

    $stmt = $pdo->prepare("UPDATE products SET name=?, model=?, brand=?, unit=?, rate=?, gst=? WHERE id=?");
    $stmt->execute([$name, $model, $brand, $unit, $rate, $gst, $id]);
}

// Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$id]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management</title>
</head>
<body>
    <h1>Mobile Brand Showroom Inventory Management</h1>

    <h2>Add Product</h2>
    <form method="POST" action="inventory.php">
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="text" name="model" placeholder="Model" required>
        <input type="text" name="brand" placeholder="Brand" required>
        <input type="text" name="unit" placeholder="Unit" required>
        <input type="number" name="rate" placeholder="Rate" required>
        <input type="number" name="gst" placeholder="GST" required>
        <button type="submit" name="add_product">Add Product</button>
    </form>

    <h2>Product List</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Model</th>
            <th>Brand</th>
            <th>Unit</th>
            <th>Rate</th>
            <th>GST</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($products as $product): ?>
        <tr>
            <td><?php echo $product['id']; ?></td>
            <td><?php echo $product['name']; ?></td>
            <td><?php echo $product['model']; ?></td>
            <td><?php echo $product['brand']; ?></td>
            <td><?php echo $product['unit']; ?></td>
            <td><?php echo $product['rate']; ?></td>
            <td><?php echo $product['gst']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $product['id']; ?>">Edit</a>
                <a href="inventory.php?delete=<?php echo $product['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html> 
    <?php endforeach; ?>
    </table>
</body>
</html>