<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Invalid username or password!";
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mobile Showroom Login</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      position: relative;
    }

    .brand-logos img {
  position: absolute;
  width: 90px;
  opacity: 0.2;
  animation: moveScaleRotate 20s ease-in-out infinite;
}

@keyframes moveScaleRotate {
  0% {
    transform: translate(0, 0) scale(1) rotate(0deg);
  }
  25% {
    transform: translate(-20px, 20px) scale(1.1) rotate(45deg);
  }
  50% {
    transform: translate(20px, -20px) scale(0.9) rotate(180deg);
  }
  75% {
    transform: translate(-10px, 10px) scale(1.05) rotate(270deg);
  }
  100% {
    transform: translate(0, 0) scale(1) rotate(360deg);
  }
}


    .login-card {
      background: rgba(255, 255, 255, 0.9);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
      z-index: 2;
      width: 350px;
      position: relative;
    }

    .login-card h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    .login-card input[type="text"],
    .login-card input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    .login-card input[type="submit"] {
      width: 100%;
      padding: 12px;
      margin-top: 20px;
      border: none;
      border-radius: 8px;
      background-color: #203a43;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .login-card input[type="submit"]:hover {
      background-color: #2c5364;
    }

    .brand-logos {
      position: fixed;
      width: 100%;
      height: 100%;
      pointer-events: none;
      top: 0;
      left: 0;
      z-index: 1;
    }

    /* Position each logo */
    .logo1  { top: 10%; left: 5%;  animation-delay: 0s; }
    .logo2  { top: 20%; left: 70%; animation-delay: 3s; }
    .logo3  { top: 40%; left: 20%; animation-delay: 6s; }
    .logo4  { top: 80%; left: 90%; animation-delay: 2s; }
    .logo5  { top: 75%; left: 25%; animation-delay: 7s; }
    .logo6  { top: 30%; left: 60%; animation-delay: 1s; }
    .logo7  { top: 50%; left: 40%; animation-delay: 5s; }
    .logo8  { top: 20%; left: 25%; animation-delay: 4s; }
    .logo9  { top: 85%; left: 75%; animation-delay: 6s; }
    .logo10 { top: 5%;  left: 50%; animation-delay: 8s; }
    .logo11 { top: 12%; left: 85%; animation-delay: 9s; }
    .logo12 { top: 88%; left: 15%; animation-delay: 2s; }
    .logo13 { top: 40%; left: 90%; animation-delay: 3s; }
    .logo14 { top: 57%; left: 5%;  animation-delay: 1s; }
    .logo15 { top: 78%; left: 50%; animation-delay: 4s; }
    .logo16 { top: 55%; left: 70%; animation-delay: 3s; }
  </style>
</head>
<body>

  <!-- Floating Background Logos -->
  <div class="brand-logos">
    <img src="logos/apple logo.png" class="logo1" alt="">
    <img src="logos/samsung logo.png" class="logo2" alt="">
    <img src="logos/oneplus logo.png" class="logo3" alt="">
    <img src="logos/oppo logo.png" class="logo4" alt="">
    <img src="logos/vivo logo.png" class="logo5" alt="">
    <img src="logos/xiaomi logo.png" class="logo6" alt="">
    <img src="logos/nokia logo.png" class="logo7" alt="">
    <img src="logos/blackberry logo.png" class="logo8" alt="">
    <img src="logos/asus logo.png" class="logo9" alt="">
    <img src="logos/google logo.png" class="logo10" alt="">
    <img src="logos/motorola logo.png" class="logo11" alt="">
    <img src="logos/huawei logo.png" class="logo12" alt="">
    <img src="logos/htc logo.png" class="logo13" alt="">
    <img src="logos/sony logo.png" class="logo14" alt="">
    <img src="logos/lenovo logo.png" class="logo15" alt="">
    <img src="logos/android.png" class="logo16" alt="">
  </div>

  <!-- Login Card -->
  <form method="POST" action="login.php">
    <div class="login-card">
      <h2>Login</h2>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" value="Login">
    </div>
  </form>

</body>
</html>