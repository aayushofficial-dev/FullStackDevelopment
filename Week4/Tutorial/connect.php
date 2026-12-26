<?php
require 'config.php';

if (!isset($dsn)) {
    throw new RuntimeException("Database DSN is not defined in config.php");
}

$pdo = new PDO($dsn, $user, $pass);
$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);
