<?php
session_start();
require "config/db.php";
require "includes/functions.php";

$message = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];

            redirect_to("dashboard.php");
        } else {
            $message = "Incorrect username or password.";
        }
    } else {
        // Deliberately identical message to the wrong-password case above,
        // so the login form doesn't leak which usernames exist.
        $message = "Incorrect username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>User Login</h2>

<?php if ($message != ""): ?>
<div class="alert alert-danger"><?php echo e($message); ?></div>
<?php endif; ?>

<form method="POST">

<input type="text"
name="username"
class="form-control mb-3"
placeholder="Username"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button type="submit"
name="login"
class="btn btn-primary">
Login
</button>

</form>

<br>

<a href="signup.php">
Create New Account
</a>
<a href="index.php" class="btn btn-secondary">Back to Home</a>

</div>

</body>
</html>
