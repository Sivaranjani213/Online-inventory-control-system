<?php
include 'db.php';
$date = date("Y-m-d");

// Query products with closing stock less than reorder level
$query = "SELECT s.*, p.reorder_level 
          FROM stock s
          JOIN product_master p ON s.product_id = p.Product_id
          WHERE s.closing_qty < p.reorder_level
          ORDER BY s.closing_qty ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reorder Level Report</title>
    <link rel="stylesheet" href="dashboard.css">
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
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .home-icon img {
            width: 40px;
            height: 40px;
            transition: transform 0.3s ease;
        }

        .home-icon img:hover {
            transform: scale(1.1);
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
            background-color: #f43f5e;
            color: white;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        tr:hover {
            background-color: #ffe4e6;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="stock-container">
        <a href="dashboard.php" class="home-icon" title="Go to Home">
            <img src="home-icon.png" alt="Home">
        </a>
        <h2>Reorder Level Report as on <?php echo $date; ?></h2>

        <table>
            <tr>
                <th>Serial No</th>
                <th>Product Name</th>
                <th>Model</th>
                <th>Brand</th>
                <th>Closing Stock</th>
                <th>Reorder Level</th>
            </tr>
            <?php
            $serial_no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$serial_no}</td>
                        <td>{$row['product_name']}</td>
                        <td>{$row['model']}</td>
                        <td>{$row['brand']}</td>
                        <td>{$row['closing_qty']}</td>
                        <td>{$row['reorder_level']}</td>
                      </tr>";
                $serial_no++;
            }

            if ($serial_no === 1) {
                echo "<tr><td colspan='6'>No products below reorder level.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>

<?php mysqli_close($conn); ?>
