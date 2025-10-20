<?php
include 'db.php';
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointments</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <h1>🏥 HPMS</h1>
  <div>
    <a href="dashboard.php">Dashboard</a>
    <a href="patients.php">Patients</a>
    <a href="doctors.php">Doctors</a>
    <a href="logout.php" class="btn danger">Logout</a>
  </div>
</div>

<!-- Header -->
<h2>Appointments</h2>
<div class="action-bar">
  <a href="dashboard.php" class="btn">⬅ Back to Dashboard</a>
  <a href="add_appointment.php" class="btn">➕ Add Appointment</a>
</div>

<!-- Table -->
<table>
  <tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Doctor</th>
    <th>Date</th>
    <th>Time</th>
    <th>Notes</th>
    <th>Actions</th>
  </tr>

  <?php
  $query = "
    SELECT a.appointment_id, p.name AS patient, d.name AS doctor, 
           a.appointment_date, a.appointment_time, a.notes
    FROM appointments a
    LEFT JOIN patients p ON a.patient_id = p.patient_id
    LEFT JOIN doctors d ON a.doctor_id = d.doctor_id
    ORDER BY a.appointment_date DESC, a.appointment_time ASC";
  
  $result = $conn->query($query);
  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()):
  ?>
  <tr>
    <td><?= $row['appointment_id'] ?></td>
    <td><?= htmlspecialchars($row['patient']) ?></td>
    <td><?= htmlspecialchars($row['doctor']) ?></td>
    <td><?= $row['appointment_date'] ?></td>
    <td><?= $row['appointment_time'] ?></td>
    <td><?= htmlspecialchars($row['notes']) ?></td>
    <td>
      <a href="edit_appointment.php?id=<?= $row['appointment_id'] ?>">✏️ Edit</a> |
      <a href="delete_appointment.php?id=<?= $row['appointment_id'] ?>" onclick="return confirm('Delete this appointment?')">🗑️ Delete</a>
    </td>
  </tr>
  <?php endwhile; } else { ?>
  <tr><td colspan="7">No appointments found.</td></tr>
  <?php } ?>
</table>

</body>
</html>
