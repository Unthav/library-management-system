<?php
require "config/db.php";
require "includes/functions.php";

$message = "";
$messageType = "success";

if (isset($_POST['signup'])) {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($fullname === '' || $email === '' || $username === '' || $password === '') {
        $message = "All fields are required.";
        $messageType = "danger";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
        $messageType = "danger";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "danger";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $fullname, $email, $username, $hashed);

        try {
            $stmt->execute();
            $message = "Registration successful! You can now log in.";
            $messageType = "success";
        } catch (mysqli_sql_exception $e) {
            if ($conn->errno === 1062) {
                $message = "That username or email is already registered.";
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
<title>Signup</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>User Registration</h2>

<?php if ($message != ""): ?>
<div class="alert alert-<?php echo e($messageType); ?>"><?php echo e($message); ?></div>
<?php endif; ?>

<form method="POST">

<input type="text"
name="fullname"
class="form-control mb-3"
placeholder="Full Name"
required>

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input type="text"
name="username"
class="form-control mb-3"
placeholder="Username"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password (min 6 characters)"
minlength="6"
required>

<button type="submit"
name="signup"
class="btn btn-success">
Signup
</button>

</form>

<br>

<a href="login.php">Already have an account? Log in</a>


</div>

</body>
</html>
