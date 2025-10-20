<?php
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
  <title>HPMS Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
  <div class="logo">
    <img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png" alt="Logo">
    <span>Hospital Patient Management System</span>
  </div>
  <div class="nav-links">
    <a href="patients.php">Patients</a>
    <a href="doctors.php">Doctors</a>
    <a href="appointments.php">Appointments</a>
    <a href="logout.php" class="btn danger">Logout</a>
  </div>
</nav>

<!-- Hero Section -->
<header class="hero">
  <h1>Welcome, <span><?= ucfirst($_SESSION['username']); ?></span> 👋</h1>
  <p>Manage hospital data efficiently — patients, doctors, and appointments — all in one place.</p>
</header>

<!-- Dashboard Cards -->
<section class="dashboard-grid">
  <div class="card">
    <img src="https://cdn-icons-png.flaticon.com/512/387/387561.png" alt="Patients">
    <h3>Patients</h3>
    <p>Manage all patient information and medical records securely.</p>
    <a href="patients.php" class="btn">Go to Patients</a>
  </div>

  <div class="card">
    <img src="https://cdn-icons-png.flaticon.com/512/3063/3063816.png" alt="Doctors">
    <h3>Doctors</h3>
    <p>View and update doctor profiles, contact details, and specializations.</p>
    <a href="doctors.php" class="btn">Go to Doctors</a>
  </div>

  <div class="card">
    <img src="https://cdn-icons-png.flaticon.com/512/3209/3209265.png" alt="Appointments">
    <h3>Appointments</h3>
    <p>Schedule, reschedule, or cancel patient appointments easily.</p>
    <a href="appointments.php" class="btn">Go to Appointments</a>
  </div>
</section>

<footer class="footer">
  <p>© <?= date('Y'); ?> Hospital Patient Management System — Built with ❤️ for better care</p>
</footer>

</body>
</html>
