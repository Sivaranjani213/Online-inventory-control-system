<?php
include 'db.php';

if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $editQuery = mysqli_query($conn, "SELECT * FROM product_master WHERE Product_id = '$edit_id'");
    $editData = mysqli_fetch_assoc($editQuery);
}

$edit_data = $editData ?? [
    'Product_id' => '',
    'Product_name' => '',
    'Model' => '',
    'Brand' => '',
    'Unit' => '',
    'rate' => '',
    'sales_rate' => '',
    'GSTPER' => '',
    'opening_stock' => '',
    'profit' => '',
    'reorder_level' => '',
    'threshold_value' => ''
];

// Handle Insert or Update
if (isset($_POST['save'])) {
    $product_id = $_POST['product_id'];
    $name = $_POST['product_name'];
    $model = $_POST['model'];
    $brand = $_POST['brand'];
    $unit = $_POST['unit'];
    $rate = $_POST['rate'];
    $sales_rate = $_POST['sales_rate'];
    $gst = $_POST['gst'];
    $opening_stock = $_POST['opening_stock'];
    $reorder = $_POST['reorder_level'];
    $threshold_value = $_POST['threshold_value'];
    $profit = $sales_rate - $rate;

    if ($product_id == '') {
        // INSERT
        $sql = "INSERT INTO product_master (Product_name, Model, Brand, Unit, rate, GSTPER, opening_stock, sales_rate, profit, reorder_level, threshold_value)
                VALUES ('$name', '$model', '$brand', '$unit', '$rate', '$gst', '$opening_stock', '$sales_rate', '$profit', '$reorder', '$threshold_value')";
    } else {
        // UPDATE
        $sql = "UPDATE product_master SET 
                    Product_name='$name',
                    Model='$model',
                    Brand='$brand',
                    Unit='$unit',
                    rate='$rate',
                    GSTPER='$gst',
                    opening_stock='$opening_stock',
                    sales_rate='$sales_rate',
                    profit='$profit',
                    reorder_level='$reorder',
                    threshold_value='$threshold_value'
                WHERE Product_id='$product_id'";
    }

    mysqli_query($conn, $sql);
    header("Location: product_master.php");
    exit();
}

// Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM product_master WHERE Product_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: product_master.php");
    exit;
}

// Edit
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM product_master WHERE Product_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $editData = $row;
        $profit = $row['profit'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Master</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
<style>
        body {
                        margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f3f4f6;
            animation: fadeIn 1s ease-in-out;
            background: linear-gradient(to right, #e0eafc, #cfdef3);
            font-family: 'Poppins', sans-serif;
        }

        .product-container {
            max-width: 1200px;
            margin: 2rem auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }

        form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        form input, form button {
            padding: 0.75rem;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
        }

        form input:focus {
            border-color: #6366f1;
        }

        form button {
            background: #6366f1;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        form button:hover {
            background: #4f46e5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            border-spacing: 0; /* Add this */
            table-layout: fixed;
        }

        th, td {
            padding: 0.75rem 1rem;
            text-align: center;
            word-wrap: break-word;
        }

        th {
            background-color: #6366f1;
            color: white;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        tr:hover {
            background-color: #e0e7ff;
        }

        .home-icon {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 999;
            background-color: #6366f1;
            padding: 15px;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        .home-icon i {
            color: white;
            font-size: 20px;
        }

        .home-icon:hover {
            transform: scale(1.1);
            background-color: #4f46e5;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

/* Specific Action Buttons */
.edit-btn {
    background-color: #3498db;
}
.edit-btn:hover {
    background-color: #2980b9;
}
.delete-btn {
    background-color: #e74c3c;
}
.delete-btn:hover {
    background-color: #c0392b;
}

    </style>
</head>
<body>

<h2><i class="fas fa-box"></i> Product Master</h2>
<a href="dashboard.php" class="home-icon">
    <i class="fas fa-home"></i>
</a>

    <div class="product-container">
    <form method="POST" action="">
            <label for="product_id">Select Product to Edit:</label>
    <select name="product_id" onchange="location = '?edit=' + this.value">
        <option value="">-- Select Product --</option>
        <?php
        $products = mysqli_query($conn, "SELECT Product_id, Product_name FROM product_master");
        while ($p = mysqli_fetch_assoc($products)) {
            $selected = ($edit_data['Product_id'] == $p['Product_id']) ? 'selected' : '';
            echo "<option value='{$p['Product_id']}' $selected>{$p['Product_name']}</option>";
        }
        ?>
    </select>
    <input type="hidden" name="product_id" value="<?= $edit_data['Product_id'] ?>"required>
    <input type="text" name="product_name" placeholder="Product Name" value="<?= $edit_data['Product_name'] ?>" required>
    <input type="text" name="model" placeholder="Model" value="<?= $edit_data['Model'] ?>" required>
    <input type="text" name="brand" placeholder="Brand" value="<?= $edit_data['Brand'] ?>" required>
    <input type="text" name="unit" placeholder="Unit" value="<?= $edit_data['Unit'] ?>" required>
    <input type="number" step="0.01" name="rate" placeholder="Rate" value="<?= $edit_data['rate'] ?>" required>
    <input type="number" step="0.01" name="sales_rate" id="sales_rate" placeholder="Sales Rate" value="<?= $edit_data['sales_rate'] ?>" required>
    <input type="number" step="0.01" name="gst" placeholder="GST (%)" value="<?= $edit_data['GSTPER'] ?>" required>
    <input type="number" name="opening_stock" placeholder="Opening Stock" value="<?= $edit_data['opening_stock'] ?>" required>
    <input type="number" name="reorder_level" placeholder="Reorder Level" value="<?= $edit_data['reorder_level'] ?>" required>
    <input type="number" name="threshold_value" placeholder="Threshold Value" value="<?= $edit_data['threshold_value'] ?>" required>
    <input type="text" name="profit" value="<?= isset($profit) ? $profit : '' ?>" readonly class="form-control" />
       <input type="hidden" name="Product_id" value="<?= $edit_data['Product_id'] ?>">


        <button name="save">Save</button>
    </form>
</div>

<!-- Product Table -->
<table class="table table-bordered" style="width: 100%; text-align: center; border-collapse: collapse;">
    <thead style="background-color: #3498db; color: white;">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Model</th>
            <th>Brand</th>
            <th>Unit</th>
            <th>Purchase Rate</th>
            <th>Sales Rate</th>
            <th>GST</th>
            <th>Opening Stock</th>
            <th>Profit</th>
            <th>Reorder Level</th>
            <th>Threshold Value</th>
            <th>Actions</th>
        </tr>
    </thead>
  <!-- The above PHP code goes here inside the <tbody> -->


<script>
    const purchaseInput = document.querySelector('input[name="rate"]');
    const salesInput = document.querySelector('input[name="sales_rate"]');
    const profitInput = document.querySelector('#profit');

    function calculateProfit() {
        const purchase = parseFloat(purchaseInput.value) || 0;
        const sales = parseFloat(salesInput.value) || 0;
        profitInput.value = (sales - purchase).toFixed(2);
    }

    purchaseInput.addEventListener('input', calculateProfit);
    salesInput.addEventListener('input', calculateProfit);
</script>

</body>
</html>

<table>
    <tbody>
        <?php
        $all = mysqli_query($conn, "SELECT * FROM product_master");
        while ($row = mysqli_fetch_assoc($all)) {
            echo "<tr>";
            echo "<td>{$row['Product_id']}</td>";
            echo "<td>{$row['Product_name']}</td>";
            echo "<td>{$row['Model']}</td>";
            echo "<td>{$row['Brand']}</td>";
            echo "<td>{$row['Unit']}</td>";
            echo "<td>{$row['rate']}</td>";
            echo "<td>{$row['sales_rate']}</td>";
            echo "<td>{$row['GSTPER']}</td>";
            echo "<td>{$row['opening_stock']}</td>";
            echo "<td>{$row['profit']}</td>";
            echo "<td>{$row['reorder_level']}</td>";
            echo "<td>{$row['threshold_value']}</td>";
            echo "<td>
                <a href='?edit={$row['Product_id']}'><button style='background-color:#2980b9;color:white;padding:5px 10px;border:none;border-radius:4px;margin:2px;'>Edit</button></a>
                <a href='?delete={$row['Product_id']}' onclick=\"return confirm('Are you sure?')\"><button style='background-color:#e74c3c;color:white;padding:5px 10px;border:none;border-radius:4px;margin:2px;'>Delete</button></a>
            </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

