<?php
require_once __DIR__ . '/config.php';

function dbConnect(): PDO
{
    $host = DB_HOST;
    $db = DB_NAME;
    $user = DB_USER;
    $pass = DB_PASS;
    $charset = DB_CHARSET;

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);

        // SYNC PHP TIME
        date_default_timezone_set('Asia/Manila');

        // SYNC DATABASE TIME (+08:00 for Philippines)
        $pdo->exec("SET time_zone = '+08:00'");

        return $pdo;
    } catch (PDOException $e) {
        // Log the error in production instead of showing details
        error_log("Database connection failed: " . $e->getMessage());
        die('Database connection failed.');
    }
}
