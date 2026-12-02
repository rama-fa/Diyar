<?php
/*  DIYAR | دِيار — Database connection (PDO) */

$host    = "localhost";
$dbname  = "diyar_db";
$db_user = "root";     // XAMPP default user
$db_pass = "";         // XAMPP default: empty password

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    error_log("DB connection failed: " . $e->getMessage());
    http_response_code(500);
    exit("عذرًا، الخدمة غير متاحة حاليًا. حاول مرة أخرى لاحقًا.");
}
