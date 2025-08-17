<?php
include 'db.php'; // Include database connection

// Insert or Update Customer Data
if (isset($_POST['save'])) {
    $id = $_POST['customer_id'];
    $name = $_POST['customer_name'];
    $address1 = $_POST['address_1'];
    $address2 = $_POST['address_2'];
    $city = $_POST['city'];
    $pincode = $_POST['pincode'];
    $mobile = $_POST['mobile'];

    if ($id == "") {
        // Insert new customer
        $query = "INSERT INTO customer_master (customer_name, address_1, address_2, city, pincode, mobile) 
                  VALUES ('$name', '$address1', '$address2', '$city', '$pincode', '$mobile')";
    } else {
        // Update existing customer
        $query = "UPDATE customer_master SET 
                  customer_name='$name', address_1='$address1', address_2='$address2', city='$city', 
                  pincode='$pincode', mobile='$mobile' WHERE customer_id=$id";
    }
    
    mysqli_query($conn, $query);
    header("Location: customer_master.php"); // Refresh the page
}

// Delete Customer
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM customer_master WHERE customer_id=$id");
    header("Location: customer_master.php"); // Refresh the page
}

// Fetch Data for Editing
$editData = ['customer_id' => '', 'customer_name' => '', 'address_1' => '', 'address_2' => '', 'city' => '', 'pincode' => '', 'mobile' => ''];
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM customer_master WHERE customer_id=$id");
    $editData = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Master</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>

                body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #eef2f3, #8e9eab);
            min-height: 100vh;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #4f46e5;
            margin-bottom: 20px;
            animation: fadeInDown 1s ease;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        form {
            background: white;
            padding: 50px;
            margin: 0 auto 30px auto;
            width: 800px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 5px rgba(99, 102, 241, 0.5);
        }

        button.btn {
            width: 100%;
            background: #6366f1;
            color: white;
            border: none;
            padding: 12px;
            margin-top: 10px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        button.btn:hover {
            background: #4f46e5;
        }

        table {
            width: 90%;
            margin: auto;
            background: white;
            border-collapse: collapse;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        th, td {
            padding: 15px;
            text-align: center;
        }

        th {
            background: #6366f1;
            color: white;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        tr:hover {
            background-color: #e0e7ff;
            transition: 0.3s;
        }

        .action-buttons button {
            margin: 2px;
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 14px;
        }

        .edit-btn {
            background: #22c55e;
        }

        .edit-btn:hover {
            background: #16a34a;
        }

        .delete-btn {
            background: #ef4444;
        }

        .delete-btn:hover {
            background: #dc2626;
        }

        /* Home Icon */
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

<a href="dashboard.php" class="home-icon" title="Go to Home">
    <i class="fas fa-home"></i>
</a>

    <h2>Customer Master</h2>

    <!-- Customer Form -->
    <form method="post">
        <input type="hidden" name="customer_id" value="<?= $editData['customer_id'] ?>">
        <input type="text" name="customer_name" value="<?= $editData['customer_name'] ?>" placeholder="Customer Name" required>
        <input type="text" name="address_1" value="<?= $editData['address_1'] ?>" placeholder="Address Line 1" required>
        <input type="text" name="address_2" value="<?= $editData['address_2'] ?>" placeholder="Address Line 2">
        <input type="text" name="city" value="<?= $editData['city'] ?>" placeholder="City" required>
        <input type="text" name="pincode" value="<?= $editData['pincode'] ?>" placeholder="Pincode" required>
        <input type="text" name="mobile" value="<?= $editData['mobile'] ?>" placeholder="Mobile Number" required>
        <button type="submit" name="save" class="btn"><?= $editData['customer_id'] ? 'Update' : 'Save' ?> Customer</button>
    </form>

    <!-- Customer Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address 1</th>
            <th>Address 2</th>
            <th>City</th>
            <th>Pincode</th>
            <th>Mobile</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM customer_master");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['customer_id']}</td>
                <td>{$row['customer_name']}</td>
                <td>{$row['address_1']}</td>
                <td>{$row['address_2']}</td>
                <td>{$row['city']}</td>
                <td>{$row['pincode']}</td>
                <td>{$row['mobile']}</td>
                <td>
                    <a href='customer_master.php?edit={$row['customer_id']}'><button class='btn'>Edit</button></a>
                    <a href='customer_master.php?delete={$row['customer_id']}' onclick='return confirm(\"Are you sure?\")'><button class='btn delete-btn'>Delete</button></a>
                </td>
            </tr>";
        }
        ?> 
    </table>

</body>
</html>
