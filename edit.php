<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $model = $_POST['model'];
    $brand = $_POST['brand'];
    $unit = $_POST['unit'];
    $rate = $_POST['rate'];
    $gst = $_POST['gst'];

    $stmt = $pdo->prepare("UPDATE products SET name=?, model=?, brand=?, unit=?, rate=?, gst=? WHERE id=?");
    $stmt->execute([$name, $model, $brand, $unit, $rate, $gst, $id]);
    header("Location: inventory.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
</head>
<body>
    <h1>Edit Product</h1>
    <form method="POST" action="edit.php?id=<?php echo $product['id']; ?>">
        <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
        <input type="text" name="model" value="<?php echo $product['model']; ?>" required>
        <input type="text" name="brand" value="<?php echo $product['brand']; ?>" required>
        <input type="text" name="unit" value="<?php echo $product['unit']; ?>" required>
        <input type="number" name="rate" value="<?php echo $product['rate']; ?>" required>
        <input type="number" name="gst" value="<?php echo $product['gst']; ?>" required>
        <button type="submit" name="update_product">Update Product</button>
    </form>
</body>
</html>