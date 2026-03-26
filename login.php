<?php

session_start();

require 'db.php';

require 'log.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];

    $password = $_POST['password'];

    $remember = isset($_POST['remember']);

    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];

        log_access("Login successful for $email");

        if ($remember) {

            $token = bin2hex(random_bytes(32));

            $stmt = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");

            $stmt->execute([$token, $user['id']]);

            setcookie('remember_token', $token, time() + 3600*24*30); // 30 days

        }

        header('Location: index.php');

        exit;

    } else {

        log_access("Login failed for $email");

        echo "Invalid credentials. <a href='index.php'>Try again</a>";

    }

}

?>