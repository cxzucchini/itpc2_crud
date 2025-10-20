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
  <title>Doctors</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <h1>🏥 HPMS</h1>
  <div>
    <a href="dashboard.php">Dashboard</a>
    <a href="patients.php">Patients</a>
    <a href="appointments.php">Appointments</a>
    <a href="logout.php" class="btn danger">Logout</a>
  </div>
</div>

<!-- Header -->
<h2>Doctor Records</h2>
<div class="action-bar">
  <a href="dashboard.php" class="btn">⬅ Back to Dashboard</a>
  <a href="add_doctor.php" class="btn">➕ Add Doctor</a>
</div>

<!-- Table -->
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Specialization</th>
    <th>Phone</th>
    <th>Actions</th>
  </tr>

  <?php
  $result = $conn->query("SELECT * FROM doctors");
  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()):
  ?>
  <tr>
    <td><?= $row['doctor_id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['specialization']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td>
      <a href="edit_doctor.php?id=<?= $row['doctor_id'] ?>">✏️ Edit</a> |
      <a href="delete_doctor.php?id=<?= $row['doctor_id'] ?>" onclick="return confirm('Delete this doctor?')">🗑️ Delete</a>
    </td>
  </tr>
  <?php endwhile; } else { ?>
  <tr><td colspan="5">No doctors found.</td></tr>
  <?php } ?>
</table>

</body>
</html>
