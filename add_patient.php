<?php
include 'db.php';
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $age = $_POST['age'];
  $gender = $_POST['gender'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];

  $conn->query("INSERT INTO patients (name, age, gender, phone, address) VALUES ('$name', '$age', '$gender', '$phone', '$address')");
  header("Location: patients.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Patient | HPMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="form-body">
  <div class="form-card">
    <h2>➕ Add New Patient</h2>
    <form method="POST" autocomplete="off">
      <div class="input-field">
        <input type="text" name="name" required>
        <label>Full Name</label>
      </div>
      <div class="input-field">
        <input type="number" name="age" required>
        <label>Age</label>
      </div>
      <div class="input-field">
        <select name="gender" required>
          <option value="">Select Gender</option>
          <option>Male</option>
          <option>Female</option>
        </select>
      </div>
      <div class="input-field">
        <input type="text" name="phone" required>
        <label>Phone Number</label>
      </div>
      <div class="input-field">
        <textarea name="address" required></textarea>
        <label>Address</label>
      </div>
      <button type="submit" name="submit" class="btn-modern">Save Patient</button>
      <a href="patients.php" class="btn-secondary">⬅ Back to Patients</a>
    </form>
  </div>
</body>
</html>
