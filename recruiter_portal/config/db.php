<?php
// Database connection (XAMPP defaults: user root, empty password)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'recruiter_portal';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (Exception $e) {
    die('Database connection failed. Start MySQL in XAMPP and import database.sql.');
}
ob_start(); // allow redirects after page output starts
if (session_status() === PHP_SESSION_NONE) { session_start(); }
define('BASE_URL', '/recruiter_portal');
