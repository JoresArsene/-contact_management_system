<?php

session_start();
include 'includes/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: contacts.php");
    } else {
        echo "<p class='text-red-500 text-center'>Invalid Credentials!</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="info">
    <h2 class="text">Registry</h2>
    <form action="" method="POST">
        <input type="text" name="username" placeholder="Enter a Username" required /> <br>

        <input type="email" name="email" placeholder="janesmith@gmail.com" required /> <br>

        <input type="password" name="password" placeholder="Password Required" required /> <br>
        
        <button type="submit">login</button>
    </form>
    <p id="text">Don't have an account? <a href="register.php">Register</a></p>
    <button type="submit" class="logout" a href="logout.php">LogOut</a></button>
    </div>
    
</body>
</html>