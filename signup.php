<?php
include 'db.php';

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = 'staff'; // default role for signups

    // check if username already exists
    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows > 0) {
        $msg = "⚠️ Username already exists. Please choose another.";
    } else {
        $conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
        $msg = "✅ Account created successfully! You can now <a href='login.php'>login</a>.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up | HPMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="login-container">
  <div class="login-card">
    <div class="login-header">
      <img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png" alt="HPMS Logo">
      <h2>Create Account</h2>
      <p>Join the Hospital Patient Management System</p>
    </div>

    <form method="POST" autocomplete="off">
      <div class="input-group">
        <input type="text" name="username" required placeholder="👤 Username">
      </div>
      <div class="input-group">
        <input type="password" name="password" required placeholder="🔒 Password">
      </div>
      <button type="submit" name="signup" class="btn-login">Sign Up</button>
    </form>

    <?php if (isset($msg)) echo "<p class='error-msg'>$msg</p>"; ?>

    <p class="signup-link">
      Already have an account? <a href="login.php">Login here</a>
    </p>
  </div>
</div>

</body>
</html>
