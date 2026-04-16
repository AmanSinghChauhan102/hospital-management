<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../../index.php"); exit(); }
include '../../config/db.php';

$bills = mysqli_query($conn,
    "SELECT b.*, p.name AS patient_name, d.name AS doctor_name
     FROM bills b
     JOIN patients p ON b.patient_id = p.id
     JOIN doctors  d ON b.doctor_id  = d.id
     ORDER BY b.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HMS - Billing</title>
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
        <a href="../appointments/view_appointments.php">📅 Appointments</a>
        <a href="view_bill.php" class="active">💰 Billing</a>
        <div class="menu-title">Account</div>
        <a href="../../auth/logout.php">🚪 Logout</a>
    </div>
    <div class="main">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <div class="page-title" style="margin:0">💰 All Bills</div>
            <a href="add_bills.php" class="btn btn-primary">+ Generate Bill</a>
        </div>
        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>
        <div class="table-box">
            <table>
                <thead>
                    <tr><th>#</th><th>Patient</th><th>Doctor</th><th>Amount</th><th>Description</th><th>Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($bills) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($bills)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['patient_name']) ?></td>
                        <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                        <td>₹<?= number_format($row['amount'], 2) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td><?= $row['bill_date'] ?></td>
                        <td>
                            <span class="badge <?= $row['status']=='Paid' ? 'badge-success' : 'badge-danger' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;color:#999">No bills found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>