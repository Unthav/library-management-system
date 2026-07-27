<?php
session_start();
require "../config/db.php";
require "../includes/auth.php";

require_admin();

if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
    http_response_code(400);
    die("Book ID missing or invalid.");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: books.php");
exit();
