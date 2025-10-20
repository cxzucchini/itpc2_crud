<?php
include 'db.php';
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

$patients = $conn->query("SELECT * FROM patients");
$doctors = $conn->query("SELECT * FROM doctors");

if (isset($_POST['submit'])) {
  $patient_id = $_POST['patient_id'];
  $doctor_id = $_POST['doctor_id'];
  $date = $_POST['appointment_date'];
  $time = $_POST['appointment_time'];
  $notes = $_POST['notes'];

  $conn->query("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, notes)
                VALUES ('$patient_id', '$doctor_id', '$date', '$time', '$notes')");
  header("Location: appointments.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Appointment | HPMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="form-body">
  <div class="form-card">
    <h2>📅 Schedule Appointment</h2>
    <form method="POST">
      <div class="input-field">
        <select name="patient_id" required>
          <option value="">Select Patient</option>
          <?php while($p = $patients->fetch_assoc()) { ?>
          <option value="<?= $p['patient_id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="input-field">
        <select name="doctor_id" required>
          <option value="">Select Doctor</option>
          <?php while($d = $doctors->fetch_assoc()) { ?>
          <option value="<?= $d['doctor_id'] ?>"><?= htmlspecialchars($d['name']) ?> (<?= htmlspecialchars($d['specialization']) ?>)</option>
          <?php } ?>
        </select>
      </div>
      <div class="input-field">
        <input type="date" name="appointment_date" required>
      </div>
      <div class="input-field">
        <input type="time" name="appointment_time" required>
      </div>
      <div class="input-field">
        <textarea name="notes" placeholder="Additional Notes"></textarea>
      </div>
      <button type="submit" name="submit" class="btn-modern">Save Appointment</button>
      <a href="appointments.php" class="btn-secondary">⬅ Back to Appointments</a>
    </form>
  </div>
</body>
</html>
