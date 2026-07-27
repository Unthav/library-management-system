<?php
require "config/db.php";
require "includes/functions.php";

$message = "";
$messageType = "success";

if (isset($_POST['send'])) {
    $name = trim($_POST['name']);
    $feedback = trim($_POST['message']);

    if ($name === '' || $feedback === '') {
        $message = "Please fill in both your name and your feedback.";
        $messageType = "danger";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO feedback (user_name, message) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $name, $feedback);

        try {
            $stmt->execute();
            $message = "Feedback submitted successfully!";
            $messageType = "success";
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $message = "Something went wrong. Please try again.";
            $messageType = "danger";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Feedback Form</h2>

<?php if ($message != ""): ?>
<div class="alert alert-<?php echo e($messageType); ?>"><?php echo e($message); ?></div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label>Your Name</label>
<input type="text"
name="name"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Your Feedback</label>
<textarea
name="message"
class="form-control"
rows="5"
required></textarea>
</div>

<button type="submit"
name="send"
class="btn btn-primary">
Submit Feedback
</button>

</form>

</div>

</body>
</html>
