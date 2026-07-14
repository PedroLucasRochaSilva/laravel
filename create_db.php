<?php
try {
    $pdo = new PDO('mysql:host=localhost;port=3306', 'root', 'root');
    $pdo->exec("CREATE DATABASE IF NOT EXISTS laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    echo "DB_CREATED\n";
} catch (PDOException $e) {
    echo "ERR:" . $e->getMessage() . "\n";
}
