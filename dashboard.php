<?php
session_start();
require "includes/auth.php";
require_login();
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h1>User Dashboard</h1>

<hr>

<a href="search.php" class="btn btn-primary">
Search Books
</a>

<a href="borrow.php" class="btn btn-success">
Borrow Book
</a>

<a href="return.php" class="btn btn-warning">
Return Book
</a>

<a href="history.php" class="btn btn-info">
My History
</a>

<a href="feedback.php" class="btn btn-secondary">
Feedback
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</body>
</html>
