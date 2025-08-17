<?php
// Include your database connection
require_once 'db.php'; 

// Sample username to test with
$username = 'admin';  // Make sure this username exists in the database

// Prepare the SQL query to check if the user exists
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
$stmt->bindParam(':username', $username);
$stmt->execute();

// Fetch user data
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Debugging output: check if we got the user back from the database
if ($user) {
    echo "User found:<br>";
    echo "Username: " . $user['username'] . "<br>";
    echo "Password: " . $user['password'] . "<br>";  // This will show the password from DB
} else {
    echo "No user found with the username '$username'.";
}
?>
