<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../../index.php"); exit(); }
include '../../config/db.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM appointments WHERE id=$id");
}
header("Location: view_appointments.php?msg=Appointment deleted successfully!");
exit();
?>