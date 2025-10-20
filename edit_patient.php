<?php
include 'db.php';
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM patients WHERE patient_id='$id'");
$patient = $result->fetch_assoc();

if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $age = $_POST['age'];
  $gender = $_POST['gender'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];

  $conn->query("UPDATE patients SET name='$name', age='$age', gender='$gender', phone='$phone', address='$address' WHERE patient_id='$id'");
  header("Location: patients.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Patient | HPMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="form-body">
  <div class="form-card">
    <h2>✏️ Edit Patient</h2>
    <form method="POST">
      <div class="input-field">
        <input type="text" name="name" value="<?= htmlspecialchars($patient['name']) ?>" required>
        <label>Full Name</label>
      </div>
      <div class="input-field">
        <input type="number" name="age" value="<?= htmlspecialchars($patient['age']) ?>" required>
        <label>Age</label>
      </div>
      <div class="input-field">
        <select name="gender" required>
          <option value="">Select Gender</option>
          <option <?= $patient['gender']=='Male'?'selected':'' ?>>Male</option>
          <option <?= $patient['gender']=='Female'?'selected':'' ?>>Female</option>
        </select>
      </div>
      <div class="input-field">
        <input type="text" name="phone" value="<?= htmlspecialchars($patient['phone']) ?>" required>
        <label>Phone Number</label>
      </div>
      <div class="input-field">
        <textarea name="address" required><?= htmlspecialchars($patient['address']) ?></textarea>
        <label>Address</label>
      </div>
      <button type="submit" name="update" class="btn-modern">Update Patient</button>
      <a href="patients.php" class="btn-secondary">⬅ Back to Patients</a>
    </form>
  </div>
</body>
</html>
