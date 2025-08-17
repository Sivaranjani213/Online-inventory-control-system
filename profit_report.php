<?php
include 'db.php';

// Initialize variables
$gross_profit = 0;

// Handle form submission for date
if (isset($_POST['submit_date'])) {
    $selected_date = $_POST['selected_date'];

    // Query to fetch sales data for the selected date and corresponding product details
    $query = "
        SELECT s.product_id, p.Product_name, p.Brand, p.rate, p.Sales_rate, 
               (p.Sales_rate - p.rate) AS Profit, SUM(s.QTY) AS Total_Sold
        FROM sales s
        JOIN product_master p ON s.product_id = p.Product_id
        WHERE s.date = '$selected_date'
        GROUP BY s.product_id
        ORDER BY Profit DESC
    ";

    $result = mysqli_query($conn, $query);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profit Report</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f3f4f6;
            animation: fadeIn 1s ease-in-out;
        }

        .report-container {
            max-width: 1200px;
            margin: 2rem auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 2rem;
            animation: fadeInUp 1.5s ease-in-out;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }

        .date-form {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .date-form input[type="date"] {
            padding: 10px;
            font-size: 1rem;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            animation: fadeIn 1.5s ease-in-out;
        }

        th, td {
            padding: 0.75rem 1rem;
            text-align: center;
        }

        th {
            background-color: #4f46e5;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        tr:hover {
            background-color: #e0e7ff;
            transform: scale(1.03);
            transition: transform 0.3s ease;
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

<!-- Floating Home Button -->
<a href="dashboard.php" class="home-icon" title="Go to Home">
    <i class="fas fa-home"></i>
</a>

<div class="report-container">
    <h2>Profit Report</h2>

    <!-- Date Selection Form -->
    <div class="date-form">
        <form method="post">
            <input type="date" name="selected_date" required>
            <button type="submit" name="submit_date" class="btn">Generate Report</button>
        </form>
    </div>

    <?php if (isset($result)) { ?>
        <table>
            <tr>
                <th>S.No</th>
                <th>Product Name</th>
                <th>Brand</th>
                <th>Purchase Rate</th>
                <th>Sales Rate</th>
                <th>Profit</th>
                <th>Total Sold</th>
            </tr>

            <?php
            $sno = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                $profit = $row['Profit'] * $row['Total_Sold'];
                $gross_profit += $profit;
                echo "<tr>
                        <td>{$sno}</td>
                        <td>{$row['Product_name']}</td>
                        <td>{$row['Brand']}</td>
                        <td>Rs. " . number_format($row['rate'], 2) . "</td>
                        <td>Rs. " . number_format($row['Sales_rate'], 2) . "</td>
                        <td>Rs. " . number_format($profit, 2) . "</td>
                        <td>{$row['Total_Sold']}</td>
                      </tr>";
                $sno++;
            }
            ?>
            <tr>
                <td colspan="6" style="text-align: right; font-weight: bold;">Gross Profit</td>
                <td>Rs. <?= number_format($gross_profit, 2) ?></td>
            </tr>
        </table>
    <?php } ?>
</div>

</body>
</html>
