<?php
session_start();
require "../config/db.php";
require "../includes/auth.php";
require "../includes/functions.php";

require_admin();

$message = "";
$messageType = "success";

if (isset($_POST['add'])) {
    $isbn   = trim($_POST['isbn']);
    $book   = trim($_POST['book_name']);
    $author = trim($_POST['author_name']);
    $year   = $_POST['publish_year'];

    if ($isbn === '' || $book === '' || $author === '' || $year === '') {
        $message = "All fields are required.";
        $messageType = "danger";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO books (isbn, book_name, author_name, publish_year, quantity, available)
             VALUES (?, ?, ?, ?, 1, 1)"
        );
        $stmt->bind_param("sssi", $isbn, $book, $author, $year);

        try {
            $stmt->execute();
            $message = "Book added successfully.";
            $messageType = "success";
        } catch (mysqli_sql_exception $e) {
            if ($conn->errno === 1062) {
                $message = "A book with that ISBN already exists.";
            } else {
                error_log($e->getMessage());
                $message = "Something went wrong. Please try again.";
            }
            $messageType = "danger";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Add Book</h2>

<?php if ($message != ""): ?>
<div class="alert alert-<?php echo e($messageType); ?>"><?php echo e($message); ?></div>
<?php endif; ?>

<form method="POST">

<input type="text"
name="isbn"
class="form-control mb-3"
placeholder="ISBN"
required>

<input type="text"
name="book_name"
class="form-control mb-3"
placeholder="Book Name"
required>

<input type="text"
name="author_name"
class="form-control mb-3"
placeholder="Author Name"
required>

<input type="number"
name="publish_year"
class="form-control mb-3"
placeholder="Publishing Year"
required>

<button name="add"
class="btn btn-success">
Add Book
</button>

</form>

<a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>

</div>

</body>
</html>
