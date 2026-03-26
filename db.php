<?php

require 'config.php';

try {

    $pdo = new PDO('sqlite:' . DB_FILE);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Connection failed: " . $e->getMessage());

}

?>