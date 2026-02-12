<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=25123846;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
