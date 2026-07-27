<?php
session_start();
require "config/db.php";
require "includes/auth.php";
require "includes/functions.php";

require_login();

$notice = "";
$noticeType = "success";

if (isset($_GET['borrow'])) {
    $isbn = $_GET['borrow'];
    $user_id = $_SESSION['user_id'];

    // Use a transaction so the borrow record and the availability count
    // stay in sync even if something fails partway through.
    $conn->begin_transaction();

    try {
        // Lock the row so two simultaneous borrow requests can't both
        // succeed when only one copy is left.
        $check = $conn->prepare(
            "SELECT * FROM books WHERE isbn = ? AND available > 0 FOR UPDATE"
        );
        $check->bind_param("s", $isbn);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows > 0) {
            $insert = $conn->prepare(
                "INSERT INTO borrow_records (user_id, isbn, borrow_date, status)
                 VALUES (?, ?, NOW(), 'Borrowed')"
            );
            $insert->bind_param("is", $user_id, $isbn);
            $insert->execute();

            $update = $conn->prepare(
                "UPDATE books SET available = available - 1 WHERE isbn = ?"
            );
            $update->bind_param("s", $isbn);
            $update->execute();

            $conn->commit();
            $notice = "Book borrowed successfully.";
            $noticeType = "success";
        } else {
            $conn->rollback();
            $notice = "Sorry, that book is not available right now.";
            $noticeType = "danger";
        }
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        error_log($e->getMessage());
        $notice = "Something went wrong. Please try again.";
        $noticeType = "danger";
    }
}

$result = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
<title>Borrow Books</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Available Books</h2>

<?php if ($notice != ""): ?>
<div class="alert alert-<?php echo e($noticeType); ?>"><?php echo e($notice); ?></div>
<?php endif; ?>

<table class="table table-bordered">

<tr>
    <th>ISBN</th>
    <th>Book Name</th>
    <th>Author Name</th>
    <th>Publishing Year</th>
    <th>Quantity</th>
    <th>Available</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>

<td><?php echo e($row['isbn']); ?></td>
<td><?php echo e($row['book_name']); ?></td>
<td><?php echo e($row['author_name']); ?></td>
<td><?php echo e($row['publish_year']); ?></td>
<td><?php echo e($row['quantity']); ?></td>
<td><?php echo e($row['available']); ?></td>

<td>

<?php if ($row['available'] > 0): ?>

<a href="borrow.php?borrow=<?php echo urlencode($row['isbn']); ?>"
class="btn btn-success">
Borrow
</a>

<?php else: ?>

<button class="btn btn-danger" disabled>
Not Available
</button>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">
Back
</a>

</div>

</body>
</html>
