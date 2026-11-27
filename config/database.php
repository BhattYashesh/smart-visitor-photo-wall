<?php
// Database connection for Smart Visitor Photo Wall.
$DB_HOST = 'localhost';
$DB_NAME = 'smart_visitor_photo_wall';
$DB_USER = 'student';
$DB_PASS = 'student';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit(
        '<h2>Database connection failed</h2>' .
        '<p>Check that MySQL is running and that config/database.php contains the correct credentials.</p>' .
        '<p>Expected database: <strong>smart_visitor_photo_wall</strong>; user: <strong>student</strong>.</p>'
    );
}
