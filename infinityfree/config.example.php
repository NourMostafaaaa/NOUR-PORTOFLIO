<?php
// Copy this file to config.php and enter the database details from InfinityFree's control panel.
// Do not upload real credentials to a public GitHub repository.
function portfolio_db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $host = 'YOUR_INFINITYFREE_MYSQL_HOST';
    $database = 'YOUR_DATABASE_NAME';
    $username = 'YOUR_DATABASE_USERNAME';
    $password = 'YOUR_DATABASE_PASSWORD';
    $pdo = new PDO(
        "mysql:host={$host};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    return $pdo;
}