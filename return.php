<?php
session_start();
require "config/db.php";
require "includes/auth.php";
require "includes/functions.php";

require_login();

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT * FROM borrow_records WHERE user_id = ? AND status = 'Borrowed'"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Return Book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Return Books</h2>

<table class="table table-bordered">

<tr>
    <th>Record ID</th>
    <th>ISBN</th>
    <th>Borrow Date</th>
    <th>Action</th>
</tr>

<?php if ($result->num_rows === 0): ?>
<tr><td colspan="4" class="text-center">You have no books currently borrowed.</td></tr>
<?php endif; ?>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>
    <td><?php echo e($row['id']); ?></td>
    <td><?php echo e($row['isbn']); ?></td>
    <td><?php echo e($row['borrow_date']); ?></td>

    <td>
        <a href="return_process.php?id=<?php echo (int) $row['id']; ?>"
           class="btn btn-warning">
           Return
        </a>
    </td>
</tr>

<?php endwhile; ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>
