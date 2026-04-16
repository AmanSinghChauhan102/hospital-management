<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../../index.php"); exit(); }
include '../../config/db.php';

$appointments = mysqli_query($conn,
    "SELECT a.*, p.name AS patient_name, d.name AS doctor_name
     FROM appointments a
     JOIN patients p ON a.patient_id = p.id
     JOIN doctors  d ON a.doctor_id  = d.id
     ORDER BY a.appointment_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HMS - Appointments</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
<div class="navbar">
    <h2>🏥 Apna Hospital</h2>
    <a href="../../auth/logout.php" style="color:white;text-decoration:none;margin-left:auto;padding:6px 14px">Logout</a>
</div>
<div class="layout">
    <div class="sidebar">
        <div class="menu-title">Main Menu</div>
        <a href="../../dashboard.php">🏠 Dashboard</a>
        <div class="menu-title">Modules</div>
        <a href="../patients/view_patients.php">👤 Patients</a>
        <a href="../doctors/view_doctors.php">🩺 Doctors</a>
        <a href="view_appointments.php" class="active">📅 Appointments</a>
        <a href="../billing/view_bills.php">💰 Billing</a>
        <div class="menu-title">Account</div>
        <a href="../../auth/logout.php">🚪 Logout</a>
    </div>
    <div class="main">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <div class="page-title" style="margin:0">📅 All Appointments</div>
            <a href="add_appointments.php" class="btn btn-primary">+ New Appointment</a>
        </div>
        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>
        <div class="table-box">
            <table>
                <thead>
                    <tr><th>#</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($appointments) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($appointments)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['patient_name']) ?></td>
                        <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                        <td><?= $row['appointment_date'] ?></td>
                        <td><?= $row['appointment_time'] ?></td>
                        <td>
                            <?php $b = $row['status']=='Confirmed' ? 'badge-success' : ($row['status']=='Cancelled' ? 'badge-danger' : 'badge-warning'); ?>
                            <span class="badge <?= $b ?>"><?= $row['status'] ?></span>
                        </td>
                        <td>
                            <a href="delete_appointments.php?id=<?= $row['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this appointment?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;color:#999">No appointments found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>