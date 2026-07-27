<?php
session_start();
require "../config/db.php";
require "../includes/auth.php";
require "../includes/functions.php";

require_admin();

$result = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
<title>Books</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Manage Books</h2>

<a href="add_book.php" class="btn btn-success mb-3">Add Book</a>
<a href="dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>ISBN</th>
<th>Book</th>
<th>Author</th>
<th>Year</th>
<th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>

<td><?php echo e($row['id']); ?></td>
<td><?php echo e($row['isbn']); ?></td>
<td><?php echo e($row['book_name']); ?></td>
<td><?php echo e($row['author_name']); ?></td>
<td><?php echo e($row['publish_year']); ?></td>

<td>
<a href="delete_book.php?id=<?php echo (int) $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this book?');">
Delete
</a>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>
