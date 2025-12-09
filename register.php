<?php

session_start();
include 'includes/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password)
    VALUES (?, ?, ?)");
    if ($stmt->execute([$username, $email, $password])) {
        header("Location: login.php");
    } else {
        echo "<p class='text-red-500 text-center'>Registration Failed!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="info">
    <h2 class="text">Registry</h2>
    <form action="" method="POST">
        <h3>Create Account</h3>
        <input type="text" name="username" placeholder="Enter Your Name Here" required /> <br> <br> 

        <input type="email" name="email" placeholder="janesmith@gmail.com" required /> <br> <br>

        <input type="phonenumber" name="phonenumber" placeholder="Phone Number Required" required /> <br> <br>

        <input type="password" name="password" placeholder="Password Required" required /> <br> <br>

        <button type="submit">Register</button>
    </form>
    <p id="text">Already have an account? <a href="login.php">LogIn</a></p>
    </div>
    
</body>
</html>