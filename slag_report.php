<?php
include 'db.php';

$query = "
    SELECT p.Product_name, p.Model, p.Brand, p.unit, p.threshold_value, p.rate, p.sales_rate
    FROM product_master p
    LEFT JOIN sales s ON p.Product_id = s.product_id
    WHERE s.product_id IS NULL
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Slag Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #fff7ed, #fef3c7);
        }

        .stock-container {
            max-width: 1200px;
            margin: 2rem auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
            padding: 2rem;
            animation: fadeIn 1s ease-in-out;
            position: relative;
        }

        .home-icon {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 999;
            background-color: #f59e0b;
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
            background-color: #f59e0b;
        }

                @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: #b45309;
            margin-bottom: 2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 0.75rem 1rem;
            text-align: center;
        }

        th {
            background-color: #f59e0b;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #fffaf0;
        }

        tr:hover {
            background-color: #fde68a;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="stock-container">
        <div class="home-button">
     <!-- Floating Home Button -->
    <a href="dashboard.php" class="home-icon" title="Go to Home">
    <i class="fas fa-home"></i>
</a>
        </div>
        <h2>Slag Products (Never Sold)</h2>
        <table>
            <tr>
                <th>S.No</th>
                <th>Product Name</th>
                <th>Model</th>
                <th>Brand</th>
                <th>Unit</th>
                <th>Threshold</th>
                <th>Purchase Rate</th>
                <th>Profit</th>
            </tr>
            <?php
            $sno = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                $profit = $row['sales_rate'] - $row['rate'];
                echo "<tr>
                        <td>{$sno}</td>
                        <td>{$row['Product_name']}</td>
                        <td>{$row['Model']}</td>
                        <td>{$row['Brand']}</td>
                        <td>{$row['unit']}</td>
                        <td>{$row['threshold_value']}</td>
                        <td>Rs. " . number_format($row['rate'], 2) . "</td>
                        <td>Rs. " . number_format($profit, 2) . "</td>
                      </tr>";
                $sno++;
            }
            if ($sno === 1) {
                echo "<tr><td colspan='8'>🎉 All products have been sold at least once.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
