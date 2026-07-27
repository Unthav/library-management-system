<?php
session_start();
require "../config/db.php";
require "../includes/auth.php";
require "../includes/functions.php";

require_admin();

$sql = "
SELECT
    borrow_records.id,
    users.fullname,
    books.book_name,
    books.isbn,
    borrow_records.borrow_date,
    borrow_records.return_date,
    borrow_records.status

FROM borrow_records

INNER JOIN users
ON borrow_records.user_id = users.id

INNER JOIN books
ON borrow_records.isbn = books.isbn

ORDER BY borrow_records.id DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Borrow Records</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Borrow Records</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Back to Dashboard
</a>

<table class="table table-bordered table-striped">

<tr>
    <th>ID</th>
    <th>User Name</th>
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

    <td><?php echo e($row['fullname']); ?></td>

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
    <td colspan="7" class="text-center">
        No Borrow Records Found
    </td>
</tr>

<?php endif; ?>

</table>

</div>

</body>
</html>
