<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM patients WHERE patient_id=$id");
header("Location: patients.php");
?>
