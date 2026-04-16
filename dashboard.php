<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: index.php"); exit(); }
include 'config/db.php';

$total_patients     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM patients"))[0];
$total_doctors      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM doctors"))[0];
$total_appointments = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM appointments"))[0];
$total_unpaid       = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM bills WHERE status='Unpaid'"))[0];

$recent = mysqli_query($conn,
    "SELECT a.id, p.name AS patient, d.name AS doctor, a.appointment_date, a.status
     FROM appointments a
     JOIN patients p ON a.patient_id = p.id
     JOIN doctors  d ON a.doctor_id  = d.id
     ORDER BY a.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HMS - Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* ===== ANIMATED BANNER ===== */
        .dash-banner {
            background: linear-gradient(135deg, #0a1628 0%, #0d2847 60%, #1a3a6b 100%);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 160px;
        }

        /* Stars background */
        .banner-stars {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }
        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: twinkle ease-in-out infinite;
        }
        @keyframes twinkle {
            0%,100% { opacity:0.2; transform:scale(1); }
            50%      { opacity:1;   transform:scale(1.4); }
        }

        /* ECG wave in banner */
        .banner-ecg {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 50px;
            overflow: hidden;
            opacity: 0.25;
        }
        .banner-ecg svg { width:200%; animation: ecgScroll 4s linear infinite; }
        @keyframes ecgScroll {
            from { transform:translateX(0); }
            to   { transform:translateX(-50%); }
        }

        /* Banner text */
        .banner-text { position:relative; z-index:2; }
        .banner-text h2 {
            color: white;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .banner-text p { color:rgba(255,255,255,0.6); font-size:14px; }
        .banner-time {
            color: #1a73e8;
            font-size: 13px;
            margin-top: 10px;
            font-weight: 500;
        }

        /* Pulsing cross */
        .banner-cross {
            position: relative;
            z-index: 2;
            animation: crossPulse 2s ease-in-out infinite;
        }
        @keyframes crossPulse {
            0%,100% { transform:scale(1);   filter:drop-shadow(0 0 10px rgba(234,67,53,0.5)); }
            50%      { transform:scale(1.08); filter:drop-shadow(0 0 25px rgba(234,67,53,0.9)); }
        }

        /* Floating medical icons */
        .med-icon {
            position: absolute;
            font-size: 20px;
            animation: medFloat ease-in-out infinite;
            opacity: 0.25;
            z-index: 1;
        }
        @keyframes medFloat {
            0%,100% { transform:translateY(0) rotate(0deg); }
            50%      { transform:translateY(-15px) rotate(10deg); }
        }

        /* ===== ANIMATED STAT CARDS ===== */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .stat-card::before {
            content:'';
            position:absolute; top:0; left:0; right:0;
            height:3px;
            background: var(--card-color);
        }
        .stat-card .icon-box {
            width:54px; height:54px;
            border-radius:12px;
            background: var(--card-bg);
            display:flex; align-items:center; justify-content:center;
            font-size:24px;
            flex-shrink:0;
            animation: iconPop 3s ease-in-out infinite;
        }
        @keyframes iconPop {
            0%,100% { transform:scale(1); }
            50%      { transform:scale(1.1); }
        }
        .stat-card .info h3 {
            font-size:30px; font-weight:700;
            color:#1e3a5f; line-height:1;
            animation: countUp 1s ease-out forwards;
        }
        .stat-card .info p { font-size:13px; color:#888; margin-top:4px; }
        .stat-card .wave {
            position:absolute; bottom:-10px; right:-10px;
            width:80px; height:80px;
            border-radius:50%;
            background: var(--card-bg);
            opacity:0.3;
        }
        /* card color themes */
        .sc-blue  { --card-color:#1a73e8; --card-bg:rgba(26,115,232,0.1); }
        .sc-green { --card-color:#34a853; --card-bg:rgba(52,168,83,0.1); }
        .sc-orange{ --card-color:#f9a825; --card-bg:rgba(249,168,37,0.1); }
        .sc-red   { --card-color:#ea4335; --card-bg:rgba(234,67,53,0.1); }

        /* ===== ACTIVITY SECTION ===== */
        .section-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
        }
        @media(max-width:900px){ .section-grid { grid-template-columns:1fr; } }

        .table-box {
            background:white; border-radius:14px;
            padding:24px; box-shadow:0 2px 12px rgba(0,0,0,0.07);
        }
        .table-box h3 { color:#1e3a5f; font-size:16px; margin-bottom:16px; }

        table { width:100%; border-collapse:collapse; font-size:14px; }
        table th {
            background:#1e3a5f; color:white;
            padding:10px 14px; text-align:left;
        }
        table td { padding:10px 14px; border-bottom:1px solid #f0f4f8; }
        table tr:hover td { background:#f8faff; }

        .badge { padding:3px 10px; border-radius:20px; font-size:12px; font-weight:500; }
        .badge-success { background:#e6f4ea; color:#2e7d32; }
        .badge-warning { background:#fff8e1; color:#f57f17; }
        .badge-danger  { background:#fce8e6; color:#c62828; }

        /* ===== RIGHT PANEL ===== */
        .right-panel { display:flex; flex-direction:column; gap:20px; }

        /* Live clock */
        .clock-box {
            background: linear-gradient(135deg, #0a1628, #1a3a6b);
            border-radius:14px; padding:24px;
            text-align:center; color:white;
            box-shadow:0 4px 15px rgba(10,22,40,0.3);
        }
        .clock-time {
            font-size:38px; font-weight:700;
            letter-spacing:3px; color:#1a73e8;
            text-shadow:0 0 20px rgba(26,115,232,0.5);
        }
        .clock-date { font-size:13px; color:rgba(255,255,255,0.5); margin-top:6px; }

        /* Mini ECG box */
        .ecg-box {
            background:white; border-radius:14px;
            padding:20px; box-shadow:0 2px 12px rgba(0,0,0,0.07);
        }
        .ecg-box h4 { font-size:14px; color:#1e3a5f; margin-bottom:14px; }
        .ecg-live {
            background:#0a1628; border-radius:8px;
            padding:12px; overflow:hidden;
            position:relative; height:70px;
        }
        .ecg-live svg { width:200%; animation:ecgScroll 3s linear infinite; }

        /* Quick links */
        .quick-links {
            background:white; border-radius:14px;
            padding:20px; box-shadow:0 2px 12px rgba(0,0,0,0.07);
        }
        .quick-links h4 { font-size:14px; color:#1e3a5f; margin-bottom:14px; }
        .ql-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .ql-btn {
            display:flex; flex-direction:column;
            align-items:center; justify-content:center;
            padding:14px 8px;
            background:#f8faff; border-radius:10px;
            text-decoration:none; color:#1e3a5f;
            font-size:12px; font-weight:500;
            border:1.5px solid #e8f0fe;
            transition:all 0.2s;
            gap:6px;
        }
        .ql-btn span { font-size:22px; }
        .ql-btn:hover {
            background:#1a73e8; color:white;
            border-color:#1a73e8;
            transform:translateY(-2px);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>🏥 Apna Hospital</h2>
    <div style="display:flex;align-items:center;gap:16px">
        <span style="color:rgba(255,255,255,0.8);font-size:13px">
            👋 Welcome, <strong><?= $_SESSION['admin'] ?></strong>
        </span>
        <a href="auth/logout.php" style="color:white;text-decoration:none;background:rgba(255,255,255,0.15);padding:6px 14px;border-radius:6px;font-size:13px">
            🚪 Logout
        </a>
    </div>
</div>

<div class="layout">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="menu-title">Main Menu</div>
        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <div class="menu-title">Modules</div>
        <a href="modules/patients/view_patients.php">👤 Patients</a>
        <a href="modules/doctors/view_doctors.php">🩺 Doctors</a>
        <a href="modules/appointments/view_appointments.php">📅 Appointments</a>
        <a href="modules/billing/view_bills.php">💰 Billing</a>
        <div class="menu-title">Account</div>
        <a href="auth/logout.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">

        <!-- Animated Banner -->
        <div class="dash-banner">
            <div class="banner-stars" id="bannerStars"></div>

            <!-- Floating medical icons -->
            <div class="med-icon" style="top:10%;left:20%;animation-duration:3s;animation-delay:0s">💊</div>
            <div class="med-icon" style="top:15%;left:40%;animation-duration:4s;animation-delay:1s">🩺</div>
            <div class="med-icon" style="top:10%;left:60%;animation-duration:3.5s;animation-delay:0.5s">💉</div>
            <div class="med-icon" style="top:20%;left:75%;animation-duration:5s;animation-delay:2s">🧬</div>
            <div class="med-icon" style="bottom:20%;left:30%;animation-duration:4s;animation-delay:1.5s">🔬</div>

            <div class="banner-text">
                <h2>🏥 Good <?php
                    $h = (int)date('H');
                    echo $h < 12 ? 'Morning' : ($h < 17 ? 'Afternoon' : 'Evening');
                ?>, <?= ucfirst($_SESSION['admin']) ?>!</h2>
                <p>Here's your hospital overview for today.</p>
                <div class="banner-time" id="bannerTime"></div>
            </div>

            <!-- Animated Cross -->
            <div class="banner-cross">
                <svg width="120" height="120" viewBox="0 0 120 120">
                    <circle cx="60" cy="60" r="55" fill="rgba(234,67,53,0.1)" stroke="rgba(234,67,53,0.3)" stroke-width="1"/>
                    <circle cx="60" cy="60" r="42" fill="rgba(234,67,53,0.08)" stroke="rgba(234,67,53,0.2)" stroke-width="1"/>
                    <rect x="42" y="28" width="36" height="10" rx="5" fill="#ea4335"/>
                    <rect x="42" y="82" width="36" height="10" rx="5" fill="#ea4335"/>
                    <rect x="28" y="42" width="10" height="36" rx="5" fill="#ea4335"/>
                    <rect x="82" y="42" width="10" height="36" rx="5" fill="#ea4335"/>
                    <circle cx="60" cy="60" r="14" fill="rgba(234,67,53,0.2)" stroke="#ea4335" stroke-width="1.5"/>
                    <circle cx="60" cy="60" r="6" fill="#ea4335"/>
                </svg>
            </div>

            <!-- ECG at bottom -->
            <div class="banner-ecg">
                <svg viewBox="0 0 800 50" preserveAspectRatio="none" height="50">
                    <polyline points="0,25 60,25 80,25 90,5 100,45 110,25 140,25 200,25 210,5 220,45 230,25 260,25 320,25 330,5 340,45 350,25 380,25 440,25 450,5 460,45 470,25 500,25 560,25 570,5 580,45 590,25 620,25 680,25 690,5 700,45 710,25 740,25 800,25"
                        fill="none" stroke="#1a73e8" stroke-width="2"/>
                </svg>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="card-grid">
            <div class="stat-card sc-blue">
                <div class="icon-box">👤</div>
                <div class="info">
                    <h3><?= $total_patients ?></h3>
                    <p>Total Patients</p>
                </div>
                <div class="wave"></div>
            </div>
            <div class="stat-card sc-green">
                <div class="icon-box">🩺</div>
                <div class="info">
                    <h3><?= $total_doctors ?></h3>
                    <p>Total Doctors</p>
                </div>
                <div class="wave"></div>
            </div>
            <div class="stat-card sc-orange">
                <div class="icon-box">📅</div>
                <div class="info">
                    <h3><?= $total_appointments ?></h3>
                    <p>Appointments</p>
                </div>
                <div class="wave"></div>
            </div>
            <div class="stat-card sc-red">
                <div class="icon-box">💰</div>
                <div class="info">
                    <h3><?= $total_unpaid ?></h3>
                    <p>Unpaid Bills</p>
                </div>
                <div class="wave"></div>
            </div>
        </div>

        <!-- Table + Right Panel -->
        <div class="section-grid">

            <!-- Recent Appointments Table -->
            <div class="table-box">
                <h3>📋 Recent Appointments</h3>
                <table>
                    <thead>
                        <tr><th>#</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    <?php if(mysqli_num_rows($recent) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($recent)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['patient']) ?></td>
                            <td><?= htmlspecialchars($row['doctor']) ?></td>
                            <td><?= $row['appointment_date'] ?></td>
                            <td>
                                <?php $b = $row['status']=='Confirmed' ? 'badge-success' : ($row['status']=='Cancelled' ? 'badge-danger' : 'badge-warning'); ?>
                                <span class="badge <?= $b ?>"><?= $row['status'] ?></span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;color:#999;padding:24px">No appointments yet</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Right Panel -->
            <div class="right-panel">

                <!-- Live Clock -->
                <div class="clock-box">
                    <div style="font-size:13px;color:rgba(255,255,255,0.5);margin-bottom:6px">🕐 Live Time</div>
                    <div class="clock-time" id="clockTime">00:00:00</div>
                    <div class="clock-date" id="clockDate"></div>
                </div>

                <!-- Live ECG -->
                <div class="ecg-box">
                    <h4>❤️ Live ECG Monitor</h4>
                    <div class="ecg-live">
                        <svg viewBox="0 0 800 60" preserveAspectRatio="none" height="46">
                            <polyline
                                points="0,30 60,30 75,30 85,5 95,55 105,30 135,30 195,30 205,5 215,55 225,30 255,30 315,30 325,5 335,55 345,30 375,30 435,30 445,5 455,55 465,30 495,30 555,30 565,5 575,55 585,30 615,30 675,30 685,5 695,55 705,30 735,30 800,30"
                                fill="none" stroke="#00e676" stroke-width="2"/>
                        </svg>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="quick-links">
                    <h4>⚡ Quick Actions</h4>
                    <div class="ql-grid">
                        <a href="modules/patients/add_patients.php" class="ql-btn">
                            <span>👤</span>Add Patient
                        </a>
                        <a href="modules/doctors/add_doctors.php" class="ql-btn">
                            <span>🩺</span>Add Doctor
                        </a>
                        <a href="modules/appointments/add_appointments.php" class="ql-btn">
                            <span>📅</span>Book Appt
                        </a>
                        <a href="modules/billing/add_bills.php" class="ql-btn">
                            <span>💰</span>New Bill
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// Live Clock
function updateClock() {
    const now  = new Date();
    const time = now.toLocaleTimeString('en-IN', {hour:'2-digit', minute:'2-digit', second:'2-digit'});
    const date = now.toLocaleDateString('en-IN', {weekday:'long', year:'numeric', month:'long', day:'numeric'});
    document.getElementById('clockTime').textContent = time;
    document.getElementById('clockDate').textContent = date;
    document.getElementById('bannerTime').textContent = '📅 ' + date;
}
updateClock();
setInterval(updateClock, 1000);

// Banner Stars
const starsContainer = document.getElementById('bannerStars');
for (let i = 0; i < 40; i++) {
    const s = document.createElement('div');
    s.className = 'star';
    const size = Math.random() * 3 + 1;
    s.style.cssText = `
        width:${size}px; height:${size}px;
        left:${Math.random()*100}%;
        top:${Math.random()*100}%;
        animation-duration:${Math.random()*3+2}s;
        animation-delay:${Math.random()*3}s;
    `;
    starsContainer.appendChild(s);
}
</script>
</body>
</html>