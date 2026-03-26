<?php

require 'db.php';

$sql = "CREATE TABLE IF NOT EXISTS users (

    id INTEGER PRIMARY KEY AUTOINCREMENT,

    email TEXT UNIQUE NOT NULL,

    password TEXT NOT NULL,

    remember_token TEXT

)";

$pdo->exec($sql);

// Insert sample user

$password = password_hash('password', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT OR IGNORE INTO users (email, password) VALUES (?, ?)");

$stmt->execute(['user@example.com', $password]);

echo "Setup complete. Sample user: user@example.com / password";

?>