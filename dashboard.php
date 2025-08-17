<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

// Reorder Alert Logic
$query = "SELECT s.product_id, s.product_name, s.closing_qty, p.reorder_level 
          FROM stock s 
          JOIN product_master p ON s.product_id = p.Product_id 
          WHERE s.closing_qty < p.reorder_level";

$result = mysqli_query($conn, $query);
$_SESSION['reorder_alerts'] = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['reorder_alerts'][] = [
            'product_name' => $row['product_name'],
            'closing_qty' => $row['closing_qty'],
            'reorder_level' => $row['reorder_level']
        ];
    }
}

// ✅ Removed the duplicate session_start here

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gadget Galore</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>


<div class="container">

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2><i class="fa-solid fa-bars-staggered"></i> Menu</h2>
            <button class="toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
        </div>

        <h3><i class="fa-solid fa-arrow-right-arrow-left"></i> Transactions</h3>
        <div class="button-container">
            <button onclick="navigate('billing_entry.php')"><i class="fa-solid fa-file-invoice"></i> Billing Entry</button>
            <button onclick="navigate('purchase.php')"><i class="fa-solid fa-cart-shopping"></i> Purchase Entry</button>
            <button onclick="navigate('collection.php')"><i class="fa-solid fa-coins"></i> Collection Entry</button>
            <button onclick="navigate('payment.php')"><i class="fa-solid fa-money-bill"></i> Payment Entry</button>
            <button onclick="navigate('sales_return_entry.php')"><i class="fa-solid fa-rotate-left"></i> Sales Return</button>
            <button onclick="navigate('purchase_return_entry.php')"><i class="fa-solid fa-rotate-right"></i> Purchase Return</button>
        </div>

        <h3><i class="fa-solid fa-cogs"></i> Masters</h3>
        <div class="button-container">
            <button onclick="navigate('product_master.php')"><i class="fa-solid fa-boxes-stacked"></i> Product Master</button>
            <button onclick="navigate('customer_master.php')"><i class="fa-solid fa-user"></i> Customer Master</button>
            <button onclick="navigate('supplier_master.php')"><i class="fa-solid fa-truck"></i> Supplier Master</button>
            <button onclick="navigate('unit_master.php')"><i class="fa-solid fa-ruler-combined"></i> Unit Master</button>
            <button onclick="navigate('maintenance.php')"><i class="fa-solid fa-screwdriver-wrench"></i> Maintenance</button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1><i class="fa-solid fa-house-laptop"></i> Welcome to Gadget Galore</h1>
    </div>

    <?php if (!empty($_SESSION['reorder_alerts'])): ?>
<div style="display: flex; justify-content: center; margin-top: 30px;">
    <div id="reorder-alert-box" style="width: 100%; max-width: 800px; max-height: 400px; overflow-y: auto; background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; padding: 25px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); position: relative;">
        <button type="button" onclick="document.getElementById('reorder-alert-box').style.display='none'" 
                style="position: absolute; top: 10px; right: 15px; background: none; border: none; font-size: 22px; color: #856404; cursor: pointer;">
            &times;
        </button>
        <h3 style="margin-top: 0; margin-bottom: 20px;"><i class="fa-solid fa-triangle-exclamation"></i> Products to be Ordered</h3>

        <table style="width: 100%; border-collapse: collapse; background-color: #fff;">
            <thead>
                <tr style="background-color: #ffe8a1;">
                    <th style="border: 1px solid #ffeeba; padding: 10px;">S.No</th>
                    <th style="border: 1px solid #ffeeba; padding: 10px;">Product Name</th>
                    <th style="border: 1px solid #ffeeba; padding: 10px;">Stock (Closing Qty)</th>
                    <th style="border: 1px solid #ffeeba; padding: 10px;">Reorder Level</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['reorder_alerts'] as $index => $item): ?>
                <tr>
                    <td style="border: 1px solid #ffeeba; padding: 10px; text-align: center;"><?php echo $index + 1; ?></td>
                    <td style="border: 1px solid #ffeeba; padding: 10px;"><?php echo $item['product_name']; ?></td>
                    <td style="border: 1px solid #ffeeba; padding: 10px; text-align: center;"><?php echo $item['closing_qty']; ?></td>
                    <td style="border: 1px solid #ffeeba; padding: 10px; text-align: center;"><?php echo $item['reorder_level']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php unset($_SESSION['reorder_alerts']); ?>
<?php endif; ?>


    <!-- Reports Section -->
    <div class="right-sidebar">
        <h2><i class="fa-solid fa-chart-line"></i> Reports</h2>
        <div class="button-container">
            <button onclick="navigate('sales_report.php')"><i class="fa-solid fa-receipt"></i> Sales Report</button>
            <button onclick="navigate('purchase_report.php')"><i class="fa-solid fa-bag-shopping"></i> Purchase Report</button>
            <button onclick="navigate('payment_report.php')"><i class="fa-solid fa-credit-card"></i> Payment Report</button>
            <button onclick="navigate('collection_report.php')"><i class="fa-solid fa-hand-holding-dollar"></i> Collection Report</button>
            <button onclick="navigate('stock.php')"><i class="fa-solid fa-boxes-packing"></i> Stock Report</button>
            <button onclick="navigate('outstanding_report.php')"><i class="fa-solid fa-money-check-dollar"></i> Outstanding Report</button>
        </div>

        <!-- MIS Reports -->
        <h2><i class="fa-solid fa-magnifying-glass-chart"></i> MIS Reports</h2>
        <div class="button-container">
            <button onclick="navigate('reorder_level_report.php')"><i class="fa-solid fa-triangle-exclamation"></i> Reorder Level Report</button>
            <button onclick="navigate('fast_moving.php')"><i class="fa-solid fa-gauge-high"></i> Fast Moving</button>
            <button onclick="navigate('slow_moving.php')"><i class="fa-solid fa-gauge-low"></i> Slow Moving</button>
            <button onclick="navigate('slag_report.php')"><i class="fa-solid fa-box-open"></i> Slag Report</button>
            <button onclick="navigate('profit_report.php')"><i class="fa-solid fa-arrow-trend-up"></i> Profit Report</button>
            <button onclick="navigate('profit_range_report.php')"><i class="fa-solid fa-arrow-trend-middle"></i> Profit Range Report</button>
        </div>
    </div>

    <!-- Logout -->
    <div class="logout-container">
        <button class="logout-btn" onclick="confirmLogout()"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
    </div>

</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("collapsed");
}
function navigate(url) {
    window.location.href = url;
}
function confirmLogout() {
    if (confirm("Are you sure you want to logout?")) {
        window.location.href = "logout.php";
    }
}
</script>

</body>
</html>