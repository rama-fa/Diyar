<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=diyar_db;charset=utf8mb4",
    "root",
    ""
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
