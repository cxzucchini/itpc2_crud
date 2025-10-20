<?php
include 'db.php';
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM doctors WHERE doctor_id='$id'");
$doctor = $result->fetch_assoc();

if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $specialization = $_POST['specialization'];
  $phone = $_POST['phone'];

  $conn->query("UPDATE doctors SET name='$name', specialization='$specialization', phone='$phone' WHERE doctor_id='$id'");
  header("Location: doctors.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Doctor | HPMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="form-body">
  <div class="form-card">
    <h2>✏️ Edit Doctor</h2>
    <form method="POST">
      <div class="input-field">
        <input type="text" name="name" value="<?= htmlspecialchars($doctor['name']) ?>" required>
        <label>Full Name</label>
      </div>
      <div class="input-field">
        <input type="text" name="specialization" value="<?= htmlspecialchars($doctor['specialization']) ?>" required>
        <label>Specialization</label>
      </div>
      <div class="input-field">
        <input type="text" name="phone" value="<?= htmlspecialchars($doctor['phone']) ?>" required>
        <label>Phone Number</label>
      </div>
      <button type="submit" name="update" class="btn-modern">Update Doctor</button>
      <a href="doctors.php" class="btn-secondary">⬅ Back to Doctors</a>
    </form>
  </div>
</body>
</html>
