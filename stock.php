<?php
include 'db.php'; // Database connection

$date = date("Y-m-d"); // Report date

// Ordered query by closing_qty descending
$query = "SELECT * FROM stock ORDER BY closing_qty ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Report</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .stock-container {
            max-width: 1200px;
            margin: 2rem auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            animation: fadeIn 1s ease-in-out;
        }

        .stock-container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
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

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
        }

        table th, table td {
            padding: 0.75rem 1rem;
            text-align: center;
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

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        table tr:last-child {
            background-color: #fef3c7;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="stock-container">
    <!-- Floating Home Button -->
    <a href="dashboard.php" class="home-icon" title="Go to Home">
    <i class="fas fa-home"></i>
</a>

        <h2>Stock Report as on <?php echo $date; ?></h2>

        <table>
            <tr>
                <th>Serial No</th>
                <th>Product Name</th>
                <th>Model</th>
                <th>Brand</th>
                <th>Opening Stock</th>
                <th>Sales</th>
                <th>Purchase</th>
                <th>Sales Return</th>
                <th>Purchase Return</th>
                <th>Closing Stock</th>
                <th>Reorder Level</th>
                <th>Purchase Rate</th>
                <th>Closing Stock Value</th>
            </tr>
            <?php
            $serial_no = 1;
            $grand_total = 0;

            while ($row = mysqli_fetch_assoc($result)) {
                $product_id = $row['product_id'];
                $closing_qty = $row['closing_qty'];

                $rateQuery = "SELECT rate, reorder_level FROM product_master WHERE Product_id = $product_id";
                $rateResult = mysqli_query($conn, $rateQuery);
                $rateRow = mysqli_fetch_assoc($rateResult);
                $rate = $rateRow ? $rateRow['rate'] : 0;
                $reorder_level = $rateRow ? $rateRow['reorder_level'] : '-';

                $closing_stock_value = $closing_qty * $rate;
                $grand_total += $closing_stock_value;

                echo "<tr>
                        <td>{$serial_no}</td>
                        <td>{$row['product_name']}</td>
                        <td>{$row['model']}</td>
                        <td>{$row['brand']}</td>
                        <td>{$row['opening_stock']}</td>
                        <td>{$row['sales_qty']}</td>
                        <td>{$row['purchase_qty']}</td>
                        <td>{$row['sales_return_qty']}</td>
                        <td>{$row['purchase_return_qty']}</td>
                        <td>{$closing_qty}</td>
                        <td>{$reorder_level}</td>
                        <td>Rs. " . number_format($rate, 2) . "</td>
                        <td>Rs. " . number_format($closing_stock_value, 2) . "</td>
                      </tr>";
                $serial_no++;
            }

            echo "<tr>
                    <td colspan='12' style='text-align: right;'>Grand Total:</td>
                    <td>Rs. " . number_format($grand_total, 2) . "</td>
                  </tr>";
            ?>
        </table>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>
