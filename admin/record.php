<?php
session_start();

include "../config/db.php";

/* Optional Admin Check
if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}
*/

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
ON borrow_records.book_id = books.id
ORDER BY borrow_records.id DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Borrow & Return Records</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">
Library Borrow / Return Records
</h2>

<a href="dashboard.php"
class="btn btn-primary mb-3">
Back To Dashboard
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>
    <th>Record ID</th>
    <th>User Name</th>
    <th>Book Name</th>
    <th>ISBN</th>
    <th>Borrow Date</th>
    <th>Return Date</th>
    <th>Status</th>
</tr>

</thead>

<tbody>

<?php

if($result->num_rows > 0)
{
    while($row = $result->fetch_assoc())
    {
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td><?php echo $row['book_name']; ?></td>

<td><?php echo $row['isbn']; ?></td>

<td><?php echo $row['borrow_date']; ?></td>

<td>
<?php
echo $row['return_date']
? $row['return_date']
: "Not Returned";
?>
</td>

<td>

<?php

if($row['status']=="Borrowed")
{
    echo "<span class='badge bg-warning text-dark'>Borrowed</span>";
}
else
{
    echo "<span class='badge bg-success'>Returned</span>";
}

?>

</td>

</tr>

<?php
    }
}
else
{
?>

<tr>
<td colspan="7" class="text-center">
No Records Found
</td>
</tr>

<?php
}
?>

</tbody>

</table>

</div>

</body>
</html>