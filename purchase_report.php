<?php
include "db.php";
$from = $to = "";
$where = "";

if (isset($_POST['filter'])) {
    $from = $_POST['from_date'];
    $to = $_POST['to_date'];
    if (!empty($from) && !empty($to)) {
        $where = "WHERE bill_date BETWEEN '$from' AND '$to'";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Report</title>

    <!-- Font Awesome (Optional for icons) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        /* Global Styles */
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7f9;
            margin: 0;
            padding: 20px;
            animation: fadeIn 0.5s ease;
            background: linear-gradient(to right, #e0eafc, #cfdef3);
            font-family: 'Poppins', sans-serif;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        h2 {
            text-align: center;
            color: #333;
            margin-top: 60px;
            font-size: 2rem;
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

        /* Filter Form Styling */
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

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        th {
            background-color: #1e40af;
            color: white;
            padding: 12px;
            font-size: 1rem;
        }

        td {
            text-align: center;
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Grand Total Styling */
        .grand-total {
            font-size: 1.2rem;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
            color: #1e40af;
        }

        /* Print Styles */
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

<div class="home-button">
<a href="dashboard.php" class="home-icon" title="Go to Home">
    <i class="fas fa-home"></i>
</a>
</div>

<h2>Purchase Report</h2>

<!-- Filter Form -->
<form method="post" class="filter-form">
    From: <input type="date" name="from_date" value="<?= $from ?>">
    To: <input type="date" name="to_date" value="<?= $to ?>">
    <input type="submit" name="filter" value="Submit">
    <button type="button" onclick="window.print()">🖨️ Print</button>
</form>

<?php
if (!empty($from) && !empty($to)) {
    $query = "SELECT * FROM purchase $where ORDER BY bill_date DESC";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $grandTotal = 0;
        echo "<table>
                <tr>
                    <th>Ref No</th>
                    <th>Product Name</th>
                    <th>Supplier ID</th>
                    <th>Bill No</th>
                    <th>Bill Date</th>
                    <th>Qty</th>
                    <th>GST %</th>
                    <th>Rate</th>
                    <th>Amount</th>
                    <th>Total</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $total = $row['total'];
            $grandTotal += $total;

            echo "<tr>
                    <td>{$row['ref_no']}</td>
                    <td>{$row['product_name']}</td>
                    <td>{$row['supplier_id']}</td>
                    <td>{$row['bill_no']}</td>
                    <td>{$row['bill_date']}</td>
                    <td>{$row['purchase_qty']}</td>
                    <td>{$row['GSTPER']}</td>
                    <td>{$row['rate']}</td>
                    <td>{$row['amount']}</td>
                    <td>{$row['total']}</td>
                </tr>";
        }

        echo "</table>";

        // Display Grand Total
        echo "<div class='grand-total'>Grand Total: ₹" . number_format($grandTotal, 2) . "</div>";
    } else {
        echo "<p style='text-align:center;'>No purchase records found for the selected date range.</p>";
    }

    mysqli_close($conn);
}
?>

</body>
</html>
