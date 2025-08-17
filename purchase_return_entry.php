<?php
include 'db.php'; // Include database connection

// Save Purchase Return Entry
if (isset($_POST['save'])) {
    $bill_no = $_POST['bill_no'];
    $supplier_id = $_POST['supplier_id'];
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name']; // Fetching Product Name
    $quantity = $_POST['quantity'];
    $rate = $_POST['rate'];
    $gst = $_POST['gst'];
    $total = $_POST['total'];

    $query = "INSERT INTO purchase_return (bill_no, supplier_id, product_id, product_name, quantity, rate, gst, total) 
              VALUES ('$bill_no', $supplier_id, $product_id, '$product_name', $quantity, $rate, $gst, $total)";

    if (!mysqli_query($conn, $query)) {
        die("SQL Error: " . mysqli_error($conn));
    }
    header("Location: purchase_return_entry.php"); // Redirect after saving
}

// Fetch products from product_master
$product_result = mysqli_query($conn, "SELECT * FROM product_master");

// Fetch suppliers from supplier_master
$supplier_result = mysqli_query($conn, "SELECT * FROM supplier_master");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Return Entry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f3f4f6;
        margin: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        animation: fadeIn 1s ease-in-out;
        background: linear-gradient(to right, #e0eafc, #cfdef3);
        font-family: 'Poppins', sans-serif;
    }

    form {
        background: white;
        max-width: 500px;
        width: 100%;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        animation: fadeInUp 0.8s ease;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 1.5rem;
    }

    input, select, button {
        width: 100%;
        padding: 0.75rem;
        margin: 0.5rem 0;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 16px;
        transition: border-color 0.3s ease;
    }

    input:focus, select:focus {
        border-color: #6366f1;
        outline: none;
    }

    .btn {
        background-color: #6366f1;
        color: white;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
        border-radius: 8px;
        margin-top: 1rem;
    }

    .btn:hover {
        background-color: #4f46e5;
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

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
    <script>
        function updateDetails() {
            const productSelect = document.getElementById("product_id");
            const productNameInput = document.getElementById("product_name");
            const rateInput = document.getElementById("rate");
            const gstInput = document.getElementById("gst");
            const quantityInput = document.getElementById("quantity");
            const totalInput = document.getElementById("total");

            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const productName = selectedOption.getAttribute("data-name");
            const rate = parseFloat(selectedOption.getAttribute("data-rate")) || 0;
            const gst = parseFloat(selectedOption.getAttribute("data-gst")) || 0;
            const quantity = parseFloat(quantityInput.value) || 0;

            productNameInput.value = productName;
            rateInput.value = rate.toFixed(2);
            gstInput.value = gst.toFixed(2);
            const total = (rate * quantity) + ((rate * quantity * gst) / 100);
            totalInput.value = total.toFixed(2);
        }
    </script>
</head>
<body>

    <!-- Home Button -->
<a href="dashboard.php" class="home-icon" title="Go to Home">
    <i class="fas fa-home"></i>
</a>
    <div class="container">
    <h2>Purchase Return Entry</h2>

    <form method="post">
        <input type="text" name="bill_no" placeholder="Bill Number" required>
        
        <!-- Supplier Selection -->
        <select name="supplier_id" required>
            <option value="">Select Supplier</option>
            <?php while ($row = mysqli_fetch_assoc($supplier_result)) { ?>
                <option value="<?= $row['supplier_id'] ?>"><?= $row['supplier_name'] ?></option>
            <?php } ?>
        </select>

        <!-- Product Selection -->
        <select name="product_id" id="product_id" onchange="updateDetails()" required>
            <option value="">Select Product</option>
            <?php while ($row = mysqli_fetch_assoc($product_result)) { ?>
                <option value="<?= $row['Product_id'] ?>" 
                        data-name="<?= $row['Product_name'] ?>"
                        data-rate="<?= $row['rate'] ?>" 
                        data-gst="<?= $row['GSTPER'] ?>">
                    <?= $row['Product_name'] ?>
                </option>
            <?php } ?>
        </select>

        <!-- Product Name (Auto-Filled) -->
        <input type="text" name="product_name" id="product_name" placeholder="Product Name" readonly>

        <input type="number" name="quantity" id="quantity" placeholder="Quantity" min="1" onchange="updateDetails()" required>
        <input type="text" name="rate" id="rate" placeholder="Rate" readonly>
        <input type="text" name="gst" id="gst" placeholder="GST (%)" readonly>
        <input type="text" name="total" id="total" placeholder="Total" readonly>

        <button type="submit" name="save" class="btn">Save</button>
        <button type="button" class="btn" onclick="window.location.href='dashboard.php'">Quit</button>
    </form>
</div>
</body>
</html>
