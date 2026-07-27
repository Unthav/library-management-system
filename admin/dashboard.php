<?php
session_start();
require "../includes/auth.php";
require_admin();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h1>Admin Dashboard</h1>

<hr>

<a href="add_book.php" class="btn btn-success">
Add Book
</a>

<a href="books.php" class="btn btn-primary">
Manage Books
</a>

<a href="users.php" class="btn btn-warning">
Users
</a>

<a href="records.php" class="btn btn-info">
Borrow Records
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</body>
</html>
