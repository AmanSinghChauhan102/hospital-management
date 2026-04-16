<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../../index.php"); exit(); }
include '../../config/db.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM patients WHERE id=$id");
}
header("Location: view_patients.php?msg=Patient deleted successfully!");
exit();
?>