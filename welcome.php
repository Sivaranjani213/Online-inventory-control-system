<?php
session_start(); // Start session to access user data

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

echo "<h2>Welcome, " . $_SESSION['username'] . "!</h2>";
echo "<p>You have successfully logged in.</p>";
?>
