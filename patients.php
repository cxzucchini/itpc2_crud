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
  <title>Patients</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <h1>🏥 HPMS</h1>
  <div>
    <a href="dashboard.php">Dashboard</a>
    <a href="doctors.php">Doctors</a>
    <a href="appointments.php">Appointments</a>
    <a href="logout.php" class="btn danger">Logout</a>
  </div>
</div>

<!-- Header Section -->
<h2>Patient Records</h2>
<div class="action-bar">
  <a href="dashboard.php" class="btn">⬅ Back to Dashboard</a>
  <a href="add_patient.php" class="btn">➕ Add Patient</a>
</div>

<!-- Patient Table -->
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Actions</th>
  </tr>

  <?php
  $result = $conn->query("SELECT * FROM patients");
  if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()):
  ?>
  <tr>
    <td><?= $row['patient_id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['age']) ?></td>
    <td><?= htmlspecialchars($row['gender']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td><?= htmlspecialchars($row['address']) ?></td>
    <td>
      <a href="edit_patient.php?id=<?= $row['patient_id'] ?>">✏️ Edit</a> |
      <a href="delete_patient.php?id=<?= $row['patient_id'] ?>" onclick="return confirm('Are you sure you want to delete this patient?')">🗑️ Delete</a>
    </td>
  </tr>
  <?php endwhile; } else { ?>
  <tr><td colspan="7">No patient records found.</td></tr>
  <?php } ?>
</table>

</body>
</html>
