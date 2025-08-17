<?php
session_start();
include 'db.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Hashing password

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
// Check for low stock products
$reorderQuery = "
    SELECT s.product_id, s.product_name, s.closing_qty, p.reorder_level 
    FROM stock s
    JOIN product_master p ON s.product_id = p.Product_id
    WHERE s.closing_qty < p.reorder_level
";
$reorderResult = mysqli_query($conn, $reorderQuery);

// Store results in session if any
$_SESSION['reorder_alerts'] = [];
if (mysqli_num_rows($reorderResult) > 0) {
    while ($row = mysqli_fetch_assoc($reorderResult)) {
        $_SESSION['reorder_alerts'][] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Montserrat', sans-serif;
      height: 100vh;
      background: linear-gradient(135deg, #667eea, #764ba2);
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      position: relative;
    }

    .login-container {
      background: rgba(255, 255, 255, 0.9);
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
      width: 350px;
      position: relative;
      z-index: 2;
      animation: popIn 0.8s ease-out;
    }

    .login-container h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    .input-group {
      position: relative;
      margin: 20px 0;
    }

    .input-group i {
      position: absolute;
      top: 13px;
      left: 15px;
      color: #999;
    }

    .input-group input {
      width: 100%;
      padding: 12px 15px 12px 45px;
      border-radius: 30px;
      border: 1px solid #ccc;
      outline: none;
      transition: 0.3s;
    }

    .input-group input:focus {
      border-color: #764ba2;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #764ba2;
      border: none;
      border-radius: 30px;
      color: white;
      font-weight: bold;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background: #667eea;
    }

    .error {
      text-align: center;
      color: red;
      margin-top: 10px;
      font-size: 14px;
    }

    /* Background animation circles */
    .background-bubbles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 0;
    }

    .background-bubbles span {
      position: absolute;
      display: block;
      width: 40px;
      height: 40px;
      background: rgba(255, 255, 255, 0.15);
      animation: float 20s linear infinite;
      bottom: -150px;
      border-radius: 50%;
    }

    .background-bubbles span:nth-child(1) { left: 10%; width: 60px; height: 60px; animation-duration: 25s; }
    .background-bubbles span:nth-child(2) { left: 20%; animation-duration: 15s; animation-delay: 2s; }
    .background-bubbles span:nth-child(3) { left: 25%; width: 80px; height: 80px; animation-duration: 20s; }
    .background-bubbles span:nth-child(4) { left: 40%; animation-duration: 18s; animation-delay: 1s; }
    .background-bubbles span:nth-child(5) { left: 55%; width: 50px; height: 50px; animation-duration: 23s; }
    .background-bubbles span:nth-child(6) { left: 65%; animation-duration: 17s; }
    .background-bubbles span:nth-child(7) { left: 70%; width: 60px; height: 60px; animation-duration: 22s; }
    .background-bubbles span:nth-child(8) { left: 80%; animation-duration: 19s; animation-delay: 2s; }

    @keyframes float {
      0% {
        transform: translateY(0) rotate(0deg);
        opacity: 0;
      }
      50% {
        opacity: 1;
      }
      100% {
        transform: translateY(-1000px) rotate(360deg);
        opacity: 0;
      }
    }

    @keyframes popIn {
      from {
        transform: scale(0.8);
        opacity: 0;
      }
      to {
        transform: scale(1);
        opacity: 1;
      }
    }
  </style>
</head>
<body>
  <div class="background-bubbles">
    <span></span><span></span><span></span><span></span>
    <span></span><span></span><span></span><span></span>
  </div>

  <div class="login-container">
    <h2><i class="fas fa-sign-in-alt"></i> Login</h2>
    
    <?php if (!empty($error)) { echo "<div class='error'>$error</div>"; } ?>

    <form method="post">
      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="username" placeholder="Username" required>
      </div>
      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
