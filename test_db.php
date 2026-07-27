<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect(
        "127.0.0.1",
        "root",
        "bishal123",
        "library_db",
        3307
    );

    echo "Database connected successfully!";
} catch (mysqli_sql_exception $e) {
    die("Database Error: " . $e->getMessage());
}