<?php 
include 'db.php'; // Database connection

// Fetch products from product_master
$productResult = mysqli_query($conn, "SELECT * FROM product_master");

// Fetch suppliers from supplier_master
$supplierResult = mysqli_query($conn, "SELECT * FROM supplier_master");

// Insert Data into purchase table
if (isset($_POST['save'])) {
    $ref_no = isset($_POST['ref_no']) ? mysqli_real_escape_string($conn, $_POST['ref_no']) : ''; // Check for existing ref_no
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $supplier_id = mysqli_real_escape_string($conn, $_POST['supplier_id']);
    $bill_no = mysqli_real_escape_string($conn, $_POST['bill_no']);
    $bill_date = mysqli_real_escape_string($conn, $_POST['bill_date']);
    $purchase_qty = mysqli_real_escape_string($conn, $_POST['purchase_qty']);
    $unit = mysqli_real_escape_string($conn, $_POST['unit']);
    $gstper = mysqli_real_escape_string($conn, $_POST['gstper']);
    $rate = mysqli_real_escape_string($conn, $_POST['rate']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $total = mysqli_real_escape_string($conn, $_POST['total']);

    if (!empty($ref_no)) {
        // **UPDATE Existing Record**
        $query = "UPDATE purchase 
                  SET product_id='$product_id', product_name='$product_name', supplier_id='$supplier_id', 
                      bill_no='$bill_no', bill_date='$bill_date', purchase_qty='$purchase_qty', 
                      unit='$unit', gstper='$gstper', rate='$rate', amount='$amount', total='$total' 
                  WHERE ref_no='$ref_no'";

        if (mysqli_query($conn, $query)) {
            echo "<script>
                    alert('Purchase Entry Updated Successfully.');
                    window.location=\"".$_SERVER["PHP_SELF"]."\";
                  </script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        $model = mysqli_real_escape_string($conn, $_POST['model']);
        $brand = mysqli_real_escape_string($conn, $_POST['brand']);

        // **INSERT New Record**
        $query = "INSERT INTO purchase (product_id, product_name, supplier_id, bill_no, bill_date, purchase_qty, unit, gstper, rate, amount, total, model, brand) 
                  VALUES ('$product_id', '$product_name', '$supplier_id', '$bill_no', '$bill_date', '$purchase_qty', '$unit', '$gstper', '$rate', '$amount', '$total', '$model', '$brand')";

        if (mysqli_query($conn, $query)) {
            $last_id = mysqli_insert_id($conn);
            echo "<script>
                    alert('Purchase Entry Saved Successfully. Your Reference Number is: $last_id');
                    window.location=\"".$_SERVER["PHP_SELF"]."\";
                  </script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}


// Delete Purchase Entry
if (isset($_GET['delete'])) {
    $ref_no = mysqli_real_escape_string($conn, $_GET['delete']);
    $deleteQuery = "DELETE FROM purchase WHERE ref_no = '$ref_no'";
    mysqli_query($conn, $deleteQuery);
    echo "<script>window.location='".$_SERVER["PHP_SELF"]."';</script>";
}
// Fetch Data for Editing
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id = $_GET['edit'];
    $query = "SELECT * FROM purchase WHERE ref_no=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $editData = mysqli_fetch_assoc($result);
    }
}

// Fetch all purchase records
$purchaseResult = mysqli_query($conn, "SELECT * FROM purchase");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Entry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
        body {
            background: linear-gradient(to right, #e0eafc, #cfdef3);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        .form-container {
            max-width: 800px;
            margin: 50px auto 20px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s;
        }

        .form-group input:focus, 
        .form-group select:focus {
            border-color: #5c6bc0;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            font-size: 16px;
            background: #5c6bc0;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }

        .btn:hover {
            background: #3949ab;
        }

        /* Table Styling */
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            font-size: 16px;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 14px 20px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #5c6bc0;
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #f1f9ff;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .edit-btn, .delete-btn {
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            margin: 2px;
            display: inline-block;
            font-size: 14px;
            color: #fff;
            transition: background-color 0.3s;
        }

        .edit-btn {
            background-color: #27ae60;
        }

        .delete-btn {
            background-color: #e74c3c;
        }

        .edit-btn:hover {
            background-color: #219150;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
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
    <body>
        <a href="dashboard.php" class="home-icon" title="Go to Home">
    <i class="fas fa-home"></i>
</a>

        <div class="form-container">
        <form method="post" action="">
            <h2>Purchase Entry</h2>
            <div class="form-group">

        <select name="product_id" id="product_id" required>
            <option value="">Select Product</option>
                <?php while ($row = mysqli_fetch_assoc($productResult)) { ?>
                <option value="<?= $row['Product_id'] ?>" 
                    data-name="<?= $row['Product_name'] ?>" 
                    data-model="<?= $row['Model'] ?>" 
                    data-brand="<?= $row['Brand'] ?>"
                    data-rate="<?= $row['rate'] ?>" 
                    data-gstper="<?= $row['GSTPER'] ?>"
                    <?= (isset($editData) && $editData['product_id'] == $row['Product_id']) ? 'selected' : '' ?>>
                    <?= $row['Product_id'] ?> - <?= $row['Product_name'] ?>
                </option>
            <?php } ?>
        </select>
            </div>

            <div class="form-group">
    <input type="hidden" name="Product_name" id="Product_name">

    <select name="supplier_id" required>
        <option value="">Select Supplier</option>
        <?php while ($row = mysqli_fetch_assoc($supplierResult)) { ?>
            <option value="<?= $row['supplier_id'] ?>" 
                <?= (isset($editData) && $editData['supplier_id'] == $row['supplier_id']) ? 'selected' : '' ?>>
                <?= $row['supplier_name'] ?>
            </option>

        <?php } ?>
    </select>
</div>
<div class="form-group">    <input type="hidden" name="ref_no" value="<?= isset($editData) ? $editData['ref_no'] : '' ?>"></div>
<div class="form-group">    <input type="hidden" name="product_name" id="product_name" 
       value="<?= isset($editData) ? $editData['product_name'] : '' ?>"></div>
<div class="form-group">   <input type="hidden" name="model" id="model"></div>
<div class="form-group">    <input type="hidden" name="brand" id="brand"></div>

    
<div class="form-group">   <input type="text" name="bill_no" placeholder="Bill No" value="<?= isset($editData) ? $editData['bill_no'] : '' ?>" required></div>
<div class="form-group">    <input type="date" name="bill_date" value="<?= isset($editData) ? $editData['bill_date'] : '' ?>" required></div>
<div class="form-group">    <input type="number" name="purchase_qty" id="purchase_qty" placeholder="Quantity" value="<?= isset($editData) ? $editData['purchase_qty'] : '' ?>" required></div>
<div class="form-group">   <input type="text" name="unit" placeholder="Unit" value="<?= isset($editData) ? $editData['unit'] : '' ?>" required></div>
<div class="form-group">    <input type="text" id="gstper" name="gstper" placeholder="GSTPER %" value="<?= isset($editData) ? $editData['GSTPER'] : '' ?>" readonly></div>
<div class="form-group">    <input type="text" id="rate" name="rate" placeholder="Rate" value="<?= isset($editData) ? $editData['rate'] : '' ?>" readonly></div>
<div class="form-group">    <input type="text" id="amount" name="amount" placeholder="Amount" value="<?= isset($editData) ? $editData['amount'] : '' ?>" readonly></div>
<div class="form-group">    <input type="text" id="total" name="total" placeholder="Total" value="<?= isset($editData) ? $editData['total'] : '' ?>" readonly></div>


    <button type="submit" name="save" class="btn">Save</button>
    <a href="dashboard.php"><button type="button" class="btn">Quit</button></a>
</div>
</form>

<h2>Purchase Records</h2>
<table>
    <tr>
        <th>Ref No</th>
        <th>Product Name</th>
        <th>Supplier ID</th>
        <th>Bill No</th>
        <th>Bill Date</th>
        <th>Quantity</th>
        <th>Rate</th>
        <th>GST%</th>
        <th>Total</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($purchaseResult)) { ?>
    <tr>
        <td><?= $row['ref_no'] ?></td>
        <td><?= $row['product_name'] ?></td>
        <td><?= $row['supplier_id'] ?></td>
        <td><?= $row['bill_no'] ?></td>
        <td><?= $row['bill_date'] ?></td>
        <td><?= $row['purchase_qty'] ?></td>
        <td><?= $row['rate'] ?></td>
        <td><?= $row['GSTPER'] ?></td>
        <td><?= $row['total'] ?></td>
        <td>
            <a href="purchase.php?edit=<?= $row['ref_no'] ?>" class="btn edit-btn">Edit</a>
            <a href="purchase.php?delete=<?= $row['ref_no'] ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this entry?');">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>


<script>
$(document).ready(function(){
    // When product dropdown changes, update fields
    $("#product_id").change(function(){
        var selectedOption = $("#product_id option:selected");
        $("#product_name").val(selectedOption.data("name"));
        $("#rate").val(selectedOption.data("rate"));
        $("#gstper").val(selectedOption.data("gstper"));
        updateModelBrand(); 
        calculateTotal();
    });

    // If editing, pre-select values in the dropdowns
    <?php if (isset($editData)) { ?>
        var productID = "<?= $editData['product_id'] ?>";
        var supplierID = "<?= $editData['supplier_id'] ?>";
        
        // Set selected product
        $("#product_id").val(productID).trigger('change'); // Ensure product change event fires
        
        // Set selected supplier
        $("select[name='supplier_id']").val(supplierID);
    <?php } ?>

    function updateModelBrand() {
        var selectedOption = document.getElementById("product_id").selectedOptions[0];

        // Populate hidden fields with model and brand
        document.getElementById('model').value = selectedOption.getAttribute('data-model');
        document.getElementById('brand').value = selectedOption.getAttribute('data-brand');
        }

    // Auto-calculate total if editing
    calculateTotal();

    // ✅ Corrected function to calculate total
    function calculateTotal() {
        var purchase_qty = parseFloat($("#purchase_qty").val()) || 0;
        var rate = parseFloat($("#rate").val()) || 0;
        var gstper = parseFloat($("#gstper").val()) || 0;
        
        var amount = purchase_qty * rate;
        var gstAmount = (amount * gstper) / 100;
        var total = amount + gstAmount;  // Ensure lowercase 'total' is used here

        $("#amount").val(amount.toFixed(2));
        $("#total").val(total.toFixed(2));  // Use lowercase 'total' here
    }

    // Trigger total calculation when quantity or rate changes
    $("#purchase_qty, #rate, #gstper").on("input", calculateTotal);
});

</script>

</body>
</html> 