<?php
include "db.php";
$from = $to = "";
$where = "";

if (isset($_POST['submit'])) {
    $from = $_POST['from_date'];
    $to = $_POST['to_date'];
    if (!empty($from) && !empty($to)) {
        $where = "WHERE s.date BETWEEN '$from' AND '$to'";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Report</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- External Styles (if needed) -->
    <link href="your-stylesheet.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7f9;
            background: linear-gradient(to right, #e0eafc, #cfdef3);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        h2 {
            text-align: center;
            color: #333;
            margin-top: 60px;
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

        .filter-form {
            text-align: center;
            margin: 20px 0;
        }

        .filter-form input[type="date"],
        .filter-form input[type="submit"],
        .filter-form button {
            padding: 8px 12px;
            margin: 0 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .filter-form input[type="submit"],
        .filter-form button {
            background-color: #1e40af;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .filter-form input[type="submit"]:hover,
        .filter-form button:hover {
            background-color: #2563eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #e5e7eb;
        }

        th {
            background-color: #1e40af;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        @media print {
            .home-button, .filter-form {
                display: none;
            }
            body {
                background-color: white;
            }
        }
    </style>
</head>
<body>

<a href="dashboard.php" class="home-icon" title="Go to Home">
    <i class="fas fa-home"></i>
</a>
    </div>

    <h2>Sales Report</h2>

    <form method="post" class="filter-form">
        From: <input type="date" name="from_date" value="<?= $from ?>" required>
        To: <input type="date" name="to_date" value="<?= $to ?>" required>
        <input type="submit" name="submit" value="Submit">
        <button type="button" onclick="window.print()">🖨️ Print</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $query = "SELECT s.Invoice, s.date, s.customer_name, p.Product_name, s.QTY, s.sales_rate, s.gst, s.total 
                  FROM sales s
                  JOIN product_master p ON s.product_id = p.Product_id
                  $where
                  ORDER BY s.date DESC";
        $result = mysqli_query($conn, $query);
        $grand_total = 0;

        if (mysqli_num_rows($result) > 0) {
            echo "<table>
                    <tr>
                        <th>Invoice</th>
                        <th>Date</th>
                        <th>Customer Name</th>
                        <th>Product Name</th>
                        <th>Qty</th>
                        <th>GST %</th>
                        <th>Rate</th>
                        <th>Total</th>
                    </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                $grand_total += $row['total'];
                echo "<tr>
                        <td>{$row['Invoice']}</td>
                        <td>{$row['date']}</td>
                        <td>{$row['customer_name']}</td>
                        <td>{$row['Product_name']}</td>
                        <td>{$row['QTY']}</td>
                        <td>{$row['gst']}</td>
                        <td>{$row['sales_rate']}</td>
                        <td>{$row['total']}</td>
                    </tr>";
            }

            echo "<tr>
                    <td colspan='7' style='text-align:right; font-weight:bold;'>Grand Total</td>
                    <td><strong>{$grand_total}</strong></td>
                  </tr>";

            echo "</table>";
        } else {
            echo "<p style='text-align:center;'>No sales records found for the selected date range.</p>";
        }
    }
    mysqli_close($conn);
    ?>

</body>
</html>
