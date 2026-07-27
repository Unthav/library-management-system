<?php
session_start();
require "config/db.php";
require "includes/auth.php";

require_login();

if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
    http_response_code(400);
    die("Record ID missing or invalid.");
}

$record_id = (int) $_GET['id'];
$user_id = $_SESSION['user_id'];

$conn->begin_transaction();

try {
    // IMPORTANT: only allow a user to return their OWN borrow record.
    // (Previously this was missing entirely, so any logged-in-or-not
    // visitor could mark any record as returned by guessing an id.)
    $get = $conn->prepare(
        "SELECT * FROM borrow_records
         WHERE id = ? AND user_id = ? AND status = 'Borrowed'
         FOR UPDATE"
    );
    $get->bind_param("ii", $record_id, $user_id);
    $get->execute();
    $row = $get->get_result()->fetch_assoc();

    if (!$row) {
        $conn->rollback();
        http_response_code(404);
        die("Borrow record not found, already returned, or it isn't yours.");
    }

    $isbn = $row['isbn'];

    $update = $conn->prepare(
        "UPDATE borrow_records SET status = 'Returned', return_date = NOW() WHERE id = ?"
    );
    $update->bind_param("i", $record_id);
    $update->execute();

    $incAvailable = $conn->prepare(
        "UPDATE books SET available = available + 1 WHERE isbn = ?"
    );
    $incAvailable->bind_param("s", $isbn);
    $incAvailable->execute();

    $conn->commit();
} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    error_log($e->getMessage());
    http_response_code(500);
    die("Something went wrong processing the return. Please try again.");
}

header("Location: return.php");
exit();
