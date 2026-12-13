<?php
declare(strict_types=1);
// ITCS333 A6 starter — registration page. See README rubric.
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die("Invalid CSRF token");
    }

    if (empty($username) || empty($password)) {
        $message = "All fields are required";
    } elseif (strlen($username) < 3) {
        $message = "Username must be at least 3 characters";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters";
    } elseif (user_create($username, $password)) {
        // user_create() hashes the password using password_hash()
        header("Location: login.php");
        exit();
    } else {
        $message = "Username is already taken";
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h1>Register</h1>
  <p><?php echo $message; ?></p>
  <form method="post" action="register.php">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>
  <p><a href="login.php">Login</a></p>
</body></html>