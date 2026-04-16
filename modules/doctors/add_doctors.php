<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../../index.php"); exit(); }
include '../../config/db.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name           = mysqli_real_escape_string($conn, $_POST['name']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $phone          = mysqli_real_escape_string($conn, $_POST['phone']);
    $email          = mysqli_real_escape_string($conn, $_POST['email']);
    $status         = $_POST['status'];

    $sql = "INSERT INTO doctors (name, specialization, phone, email, status)
            VALUES ('$name', '$specialization', '$phone', '$email', '$status')";
    if (mysqli_query($conn, $sql)) {
        header("Location: view_doctors.php?msg=Doctor added successfully!");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HMS - Add Doctor</title>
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
        <a href="view_doctors.php" class="active">🩺 Doctors</a>
        <a href="../appointments/view_appointments.php">📅 Appointments</a>
        <a href="../billing/view_bills.php">💰 Billing</a>
        <div class="menu-title">Account</div>
        <a href="../../auth/logout.php">🚪 Logout</a>
    </div>
    <div class="main">
        <div class="page-title">🩺 Add New Doctor</div>
        <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <div class="form-box">
            <form method="POST">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" placeholder="Doctor full name" required>
                </div>
                <div class="form-group">
                    <label>Specialization *</label>
                    <input type="text" name="specialization" placeholder="e.g. Cardiologist" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="Phone number">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Email address">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Add Doctor</button>
                <a href="view_doctors.php" class="btn btn-warning" style="margin-left:10px">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>