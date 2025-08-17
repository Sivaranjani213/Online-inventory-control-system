<?php
include 'db.php';

// Query to fetch product details and calculate profit
$query = "
    SELECT p.Product_name, p.Brand, p.rate, p.Sales_rate, 
           (p.Sales_rate - p.rate) AS Profit
    FROM product_master p
    ORDER BY Profit DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profit Range Report</title>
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
    <h2>Profit Range Report</h2>

    <table>
        <tr>
            <th>S.No</th>
            <th>Product Name</th>
            <th>Brand</th>
            <th>Purchase Rate</th>
            <th>Sales Rate</th>
            <th>Profit</th>
        </tr>

        <?php
        $sno = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$sno}</td>
                    <td>{$row['Product_name']}</td>
                    <td>{$row['Brand']}</td>
                    <td>Rs. " . number_format($row['rate'], 2) . "</td>
                    <td>Rs. " . number_format($row['Sales_rate'], 2) . "</td>
                    <td>Rs. " . number_format($row['Profit'], 2) . "</td>
                  </tr>";
            $sno++;
        }
        ?>
    </table>
</div>

</body>
</html>
