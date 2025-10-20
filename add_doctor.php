<?php
include 'db.php';
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $specialization = $_POST['specialization'];
  $phone = $_POST['phone'];

  $conn->query("INSERT INTO doctors (name, specialization, phone) VALUES ('$name', '$specialization', '$phone')");
  header("Location: doctors.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Doctor | HPMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="form-body">
  <div class="form-card">
    <h2>👨‍⚕️ Add New Doctor</h2>
    <form method="POST" autocomplete="off">
      <div class="input-field">
        <input type="text" name="name" required>
        <label>Full Name</label>
      </div>
      <div class="input-field">
        <input type="text" name="specialization" required>
        <label>Specialization</label>
      </div>
      <div class="input-field">
        <input type="text" name="phone" required>
        <label>Phone Number</label>
      </div>
      <button type="submit" name="submit" class="btn-modern">Save Doctor</button>
      <a href="doctors.php" class="btn-secondary">⬅ Back to Doctors</a>
    </form>
  </div>
</body>
</html>
