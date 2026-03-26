<?php

session_start();

require 'db.php';

require 'log.php';

// Check if logged in via session

if (isset($_SESSION['user_id'])) {

    $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");

    $stmt->execute([$_SESSION['user_id']]);

    $user = $stmt->fetch();

    if ($user) {

        log_access("User {$user['email']} accessed the page.");

        echo "Welcome, {$user['email']}! <a href='logout.php'>Logout</a>";

        exit;

    }

}

// Check remember cookie

if (isset($_COOKIE['remember_token'])) {

    $stmt = $pdo->prepare("SELECT id, email FROM users WHERE remember_token = ?");

    $stmt->execute([$_COOKIE['remember_token']]);

    $user = $stmt->fetch();

    if ($user) {

        $_SESSION['user_id'] = $user['id'];

        log_access("User {$user['email']} logged in via remember token.");

        echo "Welcome, {$user['email']}! <a href='logout.php'>Logout</a>";

        exit;

    }

}

// Show login form

?>

<!DOCTYPE html>

<html>

<head><title>Login</title></head>

<body>

<form action="login.php" method="post">

    Email: <input type="email" name="email" required><br>

    Password: <input type="password" name="password" required><br>

    <input type="checkbox" name="remember"> Remember me<br>

    <input type="submit" value="Login">

</form>

</body>

</html>