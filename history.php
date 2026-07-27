<?php
session_start();
require "config/db.php";
require "includes/auth.php";
require "includes/functions.php";

require_login();

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
SELECT
borrow_records.*,
books.book_name,
books.isbn

FROM borrow_records

LEFT JOIN books
ON borrow_records.isbn = books.isbn

WHERE borrow_records.user_id = ?

ORDER BY borrow_records.id DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>

<title>My Borrow History</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>My Borrow History</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Back
</a>

<table class="table table-bordered table-striped">

<tr>
    <th>ID</th>
    <th>Book Name</th>
    <th>ISBN</th>
    <th>Borrow Date</th>
    <th>Return Date</th>
    <th>Status</th>
</tr>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>

<tr>

    <td><?php echo e($row['id']); ?></td>

    <td><?php echo e($row['book_name']); ?></td>

    <td><?php echo e($row['isbn']); ?></td>

    <td>
        <?php echo e(date("d-m-Y h:i A", strtotime($row['borrow_date']))); ?>
    </td>

    <td>
        <?php if ($row['return_date'] !== null): ?>
            <?php echo e(date("d-m-Y h:i A", strtotime($row['return_date']))); ?>
        <?php else: ?>
            Not Returned
        <?php endif; ?>
    </td>

    <td>
        <?php if ($row['status'] == 'Borrowed'): ?>
            <span class="badge bg-warning">Borrowed</span>
        <?php else: ?>
            <span class="badge bg-success">Returned</span>
        <?php endif; ?>
    </td>

</tr>

    <?php endwhile; ?>
<?php else: ?>

<tr>
    <td colspan="6" class="text-center">
        No History Found
    </td>
</tr>

<?php endif; ?>

</table>

</div>

</body>
</html>
