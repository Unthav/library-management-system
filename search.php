<?php
require "config/db.php";
require "includes/functions.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$likeTerm = "%" . $search . "%";

$stmt = $conn->prepare(
    "SELECT * FROM books
     WHERE book_name LIKE ? OR author_name LIKE ? OR isbn LIKE ?"
);
$stmt->bind_param("sss", $likeTerm, $likeTerm, $likeTerm);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Search Books</h2>

<form method="GET">

<input type="text"
name="search"
value="<?php echo e($search); ?>"
class="form-control mb-3"
placeholder="Enter Book Name, Author or ISBN">

<button type="submit"
class="btn btn-primary">
Search
</button>

</form>

<table class="table table-bordered mt-4">

<tr>
    <th>ID</th>
    <th>ISBN</th>
    <th>Book Name</th>
    <th>Author</th>
    <th>Year</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo e($row['id']); ?></td>
    <td><?php echo e($row['isbn']); ?></td>
    <td><?php echo e($row['book_name']); ?></td>
    <td><?php echo e($row['author_name']); ?></td>
    <td><?php echo e($row['publish_year']); ?></td>
</tr>
<?php endwhile; ?>

</table>
<a href="index.php" class="btn btn-secondary">Back to Home</a>

</div>

</body>
</html>
