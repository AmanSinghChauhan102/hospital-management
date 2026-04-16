<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../../index.php"); exit(); }
include '../../config/db.php';

$patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HMS - Patients</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
<div class="navbar">
    <h2>🏥 Apna Hospital</h2>
    <div>
        <span style="color:white;font-size:14px">Welcome, <?= $_SESSION['admin'] ?></span>
        <a href="../../auth/logout.php">Logout</a>
    </div>
</div>
<div class="layout">
    <div class="sidebar">
        <div class="menu-title">Main Menu</div>
        <a href="../../dashboard.php">🏠 Dashboard</a>
        <div class="menu-title">Modules</div>
        <a href="view_patients.php" class="active">👤 Patients</a>
        <a href="../doctors/view_doctors.php">🩺 Doctors</a>
        <a href="../appointments/view_appointments.php">📅 Appointments</a>
        <a href="../billing/view_bills.php">💰 Billing</a>
        <div class="menu-title">Account</div>
        <a href="../../auth/logout.php">🚪 Logout</a>
    </div>
    <div class="main">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <div class="page-title" style="margin:0">👤 All Patients</div>
            <a href="add_patients.php" class="btn btn-primary">+ Add Patient</a>
        </div>
        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Blood Group</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($patients) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($patients)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= $row['age'] ?></td>
                        <td><?= $row['gender'] ?></td>
                        <td><?= $row['phone'] ?></td>
                        <td><?= $row['blood_group'] ?></td>
                        <td>
                            <a href="delete_patients.php?id=<?= $row['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this patient?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;color:#999">No patients found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>