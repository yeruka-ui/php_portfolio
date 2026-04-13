<?php
// ============================================================
//  Database connection — Lauren's Portfolio
//  Host  : localhost (XAMPP default)
//  User  : root      (XAMPP default)
//  Pass  : (empty)   (XAMPP default)
//  DB    : lauren_portfolio
// ============================================================

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'lauren_portfolio';

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE,            PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,   false);
} catch (PDOException $e) {
    http_response_code(500);
    die("Database connection failed. Please make sure the <strong>lauren_portfolio</strong> database exists in phpMyAdmin.");
}
