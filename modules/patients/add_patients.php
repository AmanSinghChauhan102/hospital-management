<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../../index.php"); exit(); }
include '../../config/db.php';

$success = $error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $age         = (int)$_POST['age'];
    $gender      = $_POST['gender'];
    $phone       = mysqli_real_escape_string($conn, $_POST['phone']);
    $address     = mysqli_real_escape_string($conn, $_POST['address']);
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);

    $sql = "INSERT INTO patients (name, age, gender, phone, address, blood_group)
            VALUES ('$name', $age, '$gender', '$phone', '$address', '$blood_group')";
    if (mysqli_query($conn, $sql)) {
        header("Location: view_patients.php?msg=Patient added successfully!");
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
    <title>HMS - Add Patient</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
<div class="navbar">
    <h2>🏥 Apna Hospital</h2>
    <a href="../../auth/logout.php" style="color:white;text-decoration:none;margin-left:auto">Logout</a>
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
        <div class="page-title">👤 Add New Patient</div>
        <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <div class="form-box">
            <form method="POST">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" placeholder="Patient full name" required>
                </div>
                <div class="form-group">
                    <label>Age *</label>
                    <input type="number" name="age" placeholder="Age" min="0" max="150" required>
                </div>
                <div class="form-group">
                    <label>Gender *</label>
                    <select name="gender" required>
                        <option value="">-- Select Gender --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="10-digit phone number">
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" rows="3" placeholder="Full address"></textarea>
                </div>
                <div class="form-group">
                    <label>Blood Group</label>
                    <select name="blood_group">
                        <option value="">-- Select --</option>
                        <option>A+</option><option>A-</option>
                        <option>B+</option><option>B-</option>
                        <option>AB+</option><option>AB-</option>
                        <option>O+</option><option>O-</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Add Patient</button>
                <a href="view_patients.php" class="btn btn-warning" style="margin-left:10px">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>