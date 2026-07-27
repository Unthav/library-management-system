<?php
session_start();
require "../config/db.php";
require "../includes/auth.php";
require "../includes/functions.php";

require_admin();

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Registered Users</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Username</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>

<td><?php echo e($row['id']); ?></td>
<td><?php echo e($row['fullname']); ?></td>
<td><?php echo e($row['email']); ?></td>
<td><?php echo e($row['username']); ?></td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>
