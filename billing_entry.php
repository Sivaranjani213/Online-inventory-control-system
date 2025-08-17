<?php
include 'db.php';

$invoice = ''; // Initialize the invoice variable to avoid the warning

if (isset($_POST['save'])) {
    $invoice_date = $_POST['invoice_date'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $sales_rate = $_POST['sales_rate'];
    $gst = $_POST['gst'];
    $total = $_POST['total'];
    
    // Customer details
    $customer_name = $_POST['customer_name'];
    $customer_address = $_POST['customer_address'];
    $customer_mobile = $_POST['customer_mobile'];

    // Auto-generate invoice number
    $query = "SELECT MAX(CAST(invoice AS UNSIGNED)) AS last_invoice FROM sales";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $last_invoice = $row['last_invoice'];
    $invoice = 'INV' . str_pad($last_invoice + 1, 4, '0', STR_PAD_LEFT); // Generate invoice number

    // Insert data into the sales table
    $query = "INSERT INTO sales (invoice, date, product_id, qty, sales_rate, gst, total, customer_name, customer_address, customer_mobile) 
              VALUES ('$invoice', '$invoice_date', '$product_id', '$quantity', '$sales_rate', '$gst', '$total', '$customer_name', '$customer_address', '$customer_mobile')";
    mysqli_query($conn, $query);

    // Redirect to the sales page or show a success message
    echo "<script>alert('Invoice $invoice has been successfully saved!'); window.location='billing_entry.php';</script>";
}

$product_result = mysqli_query($conn, "SELECT * FROM product_master");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Billing Entry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f3f4f6;
            animation: fadeIn 1s ease-in-out;
            background: linear-gradient(to right, #e0eafc, #cfdef3);
            font-family: 'Poppins', sans-serif;
        }

        .billing-container {
            max-width: 800px;
            margin: 2rem auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 2rem;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }

        form input, form select {
            width: 100%;
            padding: 10px 15px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }

        .btn, .print-btn {
            background-color: #6366f1;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover, .print-btn:hover {
            background-color: #4f46e5;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .form-actions button {
            flex: 1;
        }

        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }

            .billing-container, .billing-container * {
                visibility: visible;
            }

            .form-actions {
                display: none;
            }

            .billing-container {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 1rem;
            }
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
    </style>
    <script>
        function updateDetails() {
            const productSelect = document.getElementById("product_id");
            const rateInput = document.getElementById("sales_rate");
            const gstInput = document.getElementById("gst");
            const quantityInput = document.getElementById("quantity");
            const totalInput = document.getElementById("total");

            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const rate = parseFloat(selectedOption.getAttribute("data-rate")) || 0;
            const gst = parseFloat(selectedOption.getAttribute("data-gst")) || 0;
            const quantity = parseFloat(quantityInput.value) || 0;

            rateInput.value = rate.toFixed(2);
            gstInput.value = gst.toFixed(2);

            const total = (rate * quantity) + ((rate * quantity * gst) / 100);
            totalInput.value = total.toFixed(2);
        }

        function printInvoice() {
            window.print();
        }
    </script>
</head>
<body>

<div class="billing-container">
    <!-- Home Icon -->
    <a href="dashboard.php" class="home-icon" title="Go to Home">
        <i class="fas fa-home"></i>
    </a>

    <h2>Billing Entry</h2>

    <form method="post">
        <input type="text" name="invoice" placeholder="Invoice Number (Auto-generated)" value="<?= $invoice ?>" readonly>
        <input type="date" name="invoice_date" required>

        <!-- Customer Details -->
        <input type="text" name="customer_name" placeholder="Customer Name" required>
        <input type="text" name="customer_address" placeholder="Customer Address" required>
        <input type="text" name="customer_mobile" placeholder="Customer Mobile" required>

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

        <input type="number" name="quantity" id="quantity" placeholder="Quantity" min="1" onchange="updateDetails()" required>
        <input type="text" name="sales_rate" id="sales_rate" placeholder="Rate" readonly>
        <input type="text" name="gst" id="gst" placeholder="GST (%)" readonly>
        <input type="text" name="total" id="total" placeholder="Total" readonly>

        <div class="form-actions">
            <button type="submit" name="save" class="btn">Save</button>
            <button type="button" onclick="window.location.href='dashboard.php'" class="btn">Quit</button>
            <button type="button" onclick="printInvoice()" class="print-btn">Print</button>
        </div>
    </form>
</div>

</body>
</html>
