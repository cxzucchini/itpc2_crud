<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | HPMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="login-container">
  <div class="login-card">
    <div class="login-header">
      <img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png" alt="HPMS Logo">
      <h2>Hospital Patient Management System</h2>
      <p>Sign in to manage your hospital data efficiently</p>
    </div>

    <form method="POST" autocomplete="off">
      <div class="input-group">
        <input type="text" name="username" required placeholder="👤 Username">
      </div>
      <div class="input-group">
        <input type="password" name="password" required placeholder="🔒 Password">
      </div>
      <button type="submit" name="login" class="btn-login">Login</button>
    </form>

    <?php if (isset($error)) echo "<p class='error-msg'>$error</p>"; ?>

    <p class="signup-link">
      Don’t have an account? <a href="signup.php">Create one</a>
    </p>
  </div>
</div>

</body>
</html>
