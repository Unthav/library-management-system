<?php

// Database Configuration
$dbHost = "127.0.0.1";
$dbUser = "root";
$dbPass = "bishal123";
$dbName = "library_db";
$dbPort = 3307;

// Enable MySQL exceptions
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Database Connection Failed: " . $e->getMessage());
}