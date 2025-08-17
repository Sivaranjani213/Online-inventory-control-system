<?php
include 'db.php'; // Include database connection

$successMessage = "";

// Save Sales Return Entry
if (isset($_POST['save'])) {
    $invoice = $_POST['invoice']; // Changed from invoice_no to invoice
    $customer_id = $_POST['customer_id'];
    $product_id = $_POST['product_id'];
    $sales_return_qty = $_POST['sales_return_qty']; // Changed from returned_qty
    $unit = $_POST['unit']; // Added unit
    $rate = $_POST['rate'];
    $gst = $_POST['gst'];
    $total_refund = $_POST['total_refund'];

    $query = "INSERT INTO sales_return (Invoice, customer_id, product_id, sales_return_qty, unit, gst, sales_rate, total) 
              VALUES ('$invoice', '$customer_id', '$product_id', '$sales_return_qty', '$unit', '$gst', '$rate', '$total_refund')";
    
    if (mysqli_query($conn, $query)) {
        $last_id = mysqli_insert_id($conn); // Get last inserted reference number
        $successMessage = "Sales Return successfully added! Reference No: <strong>$last_id</strong>";
    } else {
        $successMessage = "Error: " . mysqli_error($conn);
    }
}

// Fetch products from product_master
$product_result = mysqli_query($conn, "SELECT * FROM product_master");
// Fetch customers from customer_master
$customer_result = mysqli_query($conn, "SELECT * FROM customer_master");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Return Entry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #cfd9df, #e2ebf0);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .sales-return-container {
            max-width: 600px;
            width: 90%;
            background: #fff;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            animation: fadeIn 1s ease-in-out;
            position: relative;
        }

        .sales-return-container h2 {
            text-align: left;
            color: #4f46e5;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }


        form input, form select, form button {
            width: 100%;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        form input:focus, form select:focus {
            border-color: #4f46e5;
            outline: none;
            box-shadow: 0 0 5px rgba(79,70,229,0.4);
        }

        .btn {
            background-color: #4f46e5;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        .btn:hover {
            background-color: #4338ca;
        }

        .success {
            background: #22c55e;
            color: white;
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: bold;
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
</head>
<body>

<div class="sales-return-container">
    <!-- Home Icon -->
    <!-- Floating Home Button -->
<a href="dashboard.php" class="home-icon" title="Go to Home">
    <i class="fas fa-home"></i>
</a>

    <h2>Sales Return Entry</h2>

    <?php if ($successMessage): ?>
        <div class="success"><?= $successMessage; ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="invoice" placeholder="Invoice No" required> <!-- Changed name from invoice_no -->

        <select name="customer_id" required>
            <option value="">Select Customer</option>
            <?php while ($row = mysqli_fetch_assoc($customer_result)) { ?>
                <option value="<?= $row['customer_id'] ?>">
                    <?= $row['customer_name'] ?>
                </option>
            <?php } ?>
        </select>
        
        <select name="product_id" id="product_id" onchange="updateDetails()" required>
            <option value="">Select Product</option>
            <?php while ($row = mysqli_fetch_assoc($product_result)) { ?>
                <option value="<?= $row['Product_id'] ?>" 
                        data-rate="<?= $row['sales_rate'] ?>" 
                        data-gst="<?= $row['GSTPER'] ?>">
                    <?= $row['Product_name'] ?>
                </option>
            <?php } ?>
        </select>

        <input type="number" name="sales_return_qty" id="sales_return_qty" placeholder="Returned Quantity" min="1" onchange="updateDetails()" required> <!-- Changed name from returned_qty -->
        <input type="number" name="unit" id="unit" placeholder="Unit" required> <!-- Added unit field -->
        <input type="text" name="rate" id="rate" placeholder="Rate" readonly>
        <input type="text" name="gst" id="gst" placeholder="GST (%)" readonly>
        <input type="text" name="total_refund" id="total_refund" placeholder="Total Refund Amount" readonly>

        <div class="btn-container">
            <button type="submit" name="save" class="btn">Save</button>
            <button type="button" class="btn" onclick="window.location.href='dashboard.php'">Quit</button>
        </div>
    </form>
</div>

<script>
    function updateDetails() {
        const productSelect = document.querySelector('select[name="product_id"]');
        const rateInput = document.getElementById("rate");
        const gstInput = document.getElementById("gst");
        const qtyInput = document.getElementById("sales_return_qty");
        const totalInput = document.getElementById("total_refund");

        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const rate = parseFloat(selectedOption.getAttribute("data-rate")) || 0;
        const gst = parseFloat(selectedOption.getAttribute("data-gst")) || 0;
        const qty = parseFloat(qtyInput.value) || 0;

        rateInput.value = rate.toFixed(2);
        gstInput.value = gst.toFixed(2);
        const total = (rate * qty) + ((rate * qty * gst) / 100);
        totalInput.value = total.toFixed(2);
    }
</script>

</body>
</html>
