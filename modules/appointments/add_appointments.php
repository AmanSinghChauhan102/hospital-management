<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../../index.php"); exit(); }
include '../../config/db.php';

$patients = mysqli_query($conn, "SELECT id, name FROM patients ORDER BY name");
$doctors  = mysqli_query($conn, "SELECT id, name FROM doctors WHERE status='active' ORDER BY name");
$error    = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id       = (int)$_POST['patient_id'];
    $doctor_id        = (int)$_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status           = $_POST['status'];
    $notes            = mysqli_real_escape_string($conn, $_POST['notes']);

    $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, notes)
            VALUES ($patient_id, $doctor_id, '$appointment_date', '$appointment_time', '$status', '$notes')";
    if (mysqli_query($conn, $sql)) {
        header("Location: view_appointments.php?msg=Appointment booked successfully!");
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
    <title>HMS - Add Appointment</title>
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
        <div class="page-title">📅 Book New Appointment</div>
        <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <div class="form-box">
            <form method="POST">
                <div class="form-group">
                    <label>Select Patient *</label>
                    <select name="patient_id" required>
                        <option value="">-- Select Patient --</option>
                        <?php while($p = mysqli_fetch_assoc($patients)): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Select Doctor *</label>
                    <select name="doctor_id" required>
                        <option value="">-- Select Doctor --</option>
                        <?php while($d = mysqli_fetch_assoc($doctors)): ?>
                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Appointment Date *</label>
                    <input type="date" name="appointment_date" required>
                </div>
                <div class="form-group">
                    <label>Appointment Time *</label>
                    <input type="time" name="appointment_time" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="Pending">Pending</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" rows="3" placeholder="Any additional notes..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Book Appointment</button>
                <a href="view_appointments.php" class="btn btn-warning" style="margin-left:10px">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>