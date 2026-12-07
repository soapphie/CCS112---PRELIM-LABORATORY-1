<?php
// db.php - reusable PDO connection (included by index.php and create.php)

$dbHost = 'localhost';
$dbName = 'library_inventory';
$dbUser = 'root';
$dbPass = '';          // XAMPP default: empty password

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    error_log('DB connection failed: ' . $e->getMessage());
    exit('<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<link rel="stylesheet" href="assets/css/style.css"><title>Database Error</title></head>'
        . '<body><main class="container"><div class="alert alert-error">'
        . 'Unable to connect to the database. Make sure MySQL is running in XAMPP '
        . 'and that the <strong>library_inventory</strong> database has been imported.'
        . '</div></main></body></html>');
}
