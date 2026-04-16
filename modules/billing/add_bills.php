<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../../index.php"); exit(); }
include '../../config/db.php';

$patients = mysqli_query($conn, "SELECT id, name FROM patients ORDER BY name");
$doctors  = mysqli_query($conn, "SELECT id, name FROM doctors WHERE status='active' ORDER BY name");
$error    = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id  = (int)$_POST['patient_id'];
    $doctor_id   = (int)$_POST['doctor_id'];
    $amount      = (float)$_POST['amount'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status      = $_POST['status'];
    $bill_date   = $_POST['bill_date'];

    $sql = "INSERT INTO bills (patient_id, doctor_id, amount, description, status, bill_date)
            VALUES ($patient_id, $doctor_id, $amount, '$description', '$status', '$bill_date')";
    if (mysqli_query($conn, $sql)) {
        header("Location: view_bill.php?msg=Bill generated successfully!");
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
    <title>HMS - Generate Bill</title>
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
        <div class="page-title">💰 Generate New Bill</div>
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
                    <label>Amount (₹) *</label>
                    <input type="number" name="amount" placeholder="e.g. 500.00" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="Services provided..."></textarea>
                </div>
                <div class="form-group">
                    <label>Bill Date *</label>
                    <input type="date" name="bill_date" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>Payment Status</label>
                    <select name="status">
                        <option value="Unpaid">Unpaid</option>
                        <option value="Paid">Paid</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Generate Bill</button>
                <a href="view_bills.php" class="btn btn-warning" style="margin-left:10px">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>