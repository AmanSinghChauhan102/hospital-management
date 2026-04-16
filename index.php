<?php
session_start();
if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'config/db.php';
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = MD5($_POST['password']);
    $query    = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result   = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HMS - Login</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            min-height: 100vh;
            display: flex;
            background: #0a1628;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ===== LEFT SIDE — ANIMATION ===== */
        .anim-side {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(135deg, #0a1628 0%, #0d2847 50%, #0a1628 100%);
        }

        /* Floating particles */
        .particles {
            position: absolute;
            width: 100%; height: 100%;
            top: 0; left: 0;
        }
        .particle {
            position: absolute;
            width: 4px; height: 4px;
            background: rgba(26,115,232,0.6);
            border-radius: 50%;
            animation: floatUp linear infinite;
        }
        @keyframes floatUp {
            0%   { transform: translateY(100vh) scale(0); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 0.6; }
            100% { transform: translateY(-100px) scale(1.5); opacity: 0; }
        }

        /* ECG Line */
        .ecg-container {
            position: absolute;
            bottom: 80px;
            left: 0; right: 0;
            height: 80px;
            overflow: hidden;
        }
        .ecg-svg { width: 200%; height: 80px; animation: ecgMove 3s linear infinite; }
        @keyframes ecgMove {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* Hospital Building */
        .hospital-scene {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        .hospital-scene svg {
            filter: drop-shadow(0 0 30px rgba(26,115,232,0.4));
            animation: hospitalGlow 3s ease-in-out infinite;
        }
        @keyframes hospitalGlow {
            0%,100% { filter: drop-shadow(0 0 20px rgba(26,115,232,0.3)); }
            50%     { filter: drop-shadow(0 0 50px rgba(26,115,232,0.7)); }
        }

        .anim-title {
            color: white;
            font-size: 26px;
            font-weight: 700;
            margin-top: 24px;
            letter-spacing: 1px;
        }
        .anim-sub {
            color: rgba(255,255,255,0.5);
            font-size: 14px;
            margin-top: 8px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Rotating ring */
        .ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(26,115,232,0.2);
            animation: rotate linear infinite;
        }
        .ring:nth-child(1) { width:300px; height:300px; animation-duration:20s; top:50%; left:50%; transform:translate(-50%,-50%); }
        .ring:nth-child(2) { width:450px; height:450px; animation-duration:30s; top:50%; left:50%; transform:translate(-50%,-50%); animation-direction:reverse; }
        .ring:nth-child(3) { width:600px; height:600px; animation-duration:40s; top:50%; left:50%; transform:translate(-50%,-50%); }
        @keyframes rotate {
            from { transform: translate(-50%,-50%) rotate(0deg); }
            to   { transform: translate(-50%,-50%) rotate(360deg); }
        }

        /* Dot on ring */
        .ring-dot {
            position: absolute;
            width: 8px; height: 8px;
            background: #1a73e8;
            border-radius: 50%;
            top: -4px; left: 50%;
            box-shadow: 0 0 10px #1a73e8;
        }

        /* Stats floating */
        .float-stat {
            position: absolute;
            background: rgba(26,115,232,0.15);
            border: 1px solid rgba(26,115,232,0.3);
            border-radius: 10px;
            padding: 10px 16px;
            color: white;
            font-size: 13px;
            backdrop-filter: blur(10px);
            animation: floatStat 4s ease-in-out infinite;
        }
        .float-stat span { display:block; font-size:20px; font-weight:700; color:#1a73e8; }
        .float-stat:nth-child(1) { top:15%; left:8%; animation-delay:0s; }
        .float-stat:nth-child(2) { top:20%; right:8%; animation-delay:1s; }
        .float-stat:nth-child(3) { bottom:25%; left:8%; animation-delay:2s; }
        .float-stat:nth-child(4) { bottom:20%; right:8%; animation-delay:3s; }
        @keyframes floatStat {
            0%,100% { transform: translateY(0); }
            50%     { transform: translateY(-12px); }
        }

        /* Heartbeat dot */
        .heartbeat {
            display: inline-block;
            width: 10px; height: 10px;
            background: #ea4335;
            border-radius: 50%;
            margin-left: 8px;
            animation: beat 1s ease-in-out infinite;
            box-shadow: 0 0 0 0 rgba(234,67,53,0.4);
        }
        @keyframes beat {
            0%  { transform:scale(1);   box-shadow: 0 0 0 0 rgba(234,67,53,0.6); }
            70% { transform:scale(1.3); box-shadow: 0 0 0 10px rgba(234,67,53,0); }
            100%{ transform:scale(1);   box-shadow: 0 0 0 0 rgba(234,67,53,0); }
        }

        /* ===== RIGHT SIDE — LOGIN FORM ===== */
        .login-side {
            width: 420px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
            box-shadow: -10px 0 40px rgba(0,0,0,0.3);
        }
        .login-inner { width: 100%; }
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-logo .logo-icon {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 14px;
            box-shadow: 0 8px 20px rgba(26,115,232,0.3);
            animation: logoFloat 3s ease-in-out infinite;
        }
        @keyframes logoFloat {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-6px); }
        }
        .login-logo h2 { color:#1e3a5f; font-size:22px; font-weight:700; }
        .login-logo p  { color:#888; font-size:13px; margin-top:4px; }

        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:13px; color:#555; margin-bottom:6px; font-weight:500; }
        .input-wrap { position:relative; }
        .input-wrap span {
            position:absolute; left:12px; top:50%;
            transform:translateY(-50%);
            font-size:16px;
        }
        .input-wrap input {
            width:100%; padding:11px 12px 11px 38px;
            border:1.5px solid #e0e7f0;
            border-radius:8px; font-size:14px;
            outline:none; transition:border 0.2s, box-shadow 0.2s;
            background:#f8faff;
        }
        .input-wrap input:focus {
            border-color:#1a73e8;
            box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
            background:#fff;
        }

        .login-btn {
            width:100%; padding:13px;
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            color:white; border:none; border-radius:8px;
            font-size:15px; font-weight:600;
            cursor:pointer; margin-top:6px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 15px rgba(26,115,232,0.3);
        }
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26,115,232,0.4);
        }
        .login-btn:active { transform: translateY(0); }

        .alert-danger {
            background:#fce8e6; color:#c62828;
            border:1px solid #f5c6cb;
            padding:10px 14px; border-radius:8px;
            font-size:13px; margin-bottom:16px;
        }
        .default-hint {
            text-align:center; margin-top:16px;
            font-size:12px; color:#aaa;
        }
        .default-hint code {
            background:#f0f4f8; padding:2px 6px;
            border-radius:4px; color:#1a73e8;
        }

        @media (max-width: 768px) {
            .anim-side { display:none; }
            .login-side { width:100%; }
        }
    </style>
</head>
<body>

<!-- LEFT: Animation Side -->
<div class="anim-side">

    <!-- Rotating Rings -->
    <div class="ring"><div class="ring-dot"></div></div>
    <div class="ring"><div class="ring-dot"></div></div>
    <div class="ring"><div class="ring-dot"></div></div>

    <!-- Floating Particles -->
    <div class="particles" id="particles"></div>

    <!-- Floating Stats -->
    <div class="float-stat"><span>1,240</span>Patients Served</div>
    <div class="float-stat"><span>48</span>Doctors</div>
    <div class="float-stat"><span>99.8%</span>Uptime</div>
    <div class="float-stat"><span>24/7</span>Support</div>

    <!-- Main Hospital SVG -->
    <div class="hospital-scene">
        <svg width="220" height="200" viewBox="0 0 220 200" fill="none">
            <!-- Building -->
            <rect x="40" y="80" width="140" height="110" rx="4" fill="#1a3a6b" stroke="#1a73e8" stroke-width="1.5"/>
            <!-- Roof -->
            <rect x="30" y="65" width="160" height="20" rx="3" fill="#1e4d8c" stroke="#1a73e8" stroke-width="1.5"/>
            <!-- Cross sign -->
            <rect x="95" y="20" width="30" height="8" rx="4" fill="#ea4335"/>
            <rect x="106" y="9" width="8" height="30" rx="4" fill="#ea4335"/>
            <!-- Windows row 1 -->
            <rect x="55"  y="95" width="22" height="18" rx="2" fill="#1a73e8" opacity="0.8"/>
            <rect x="99"  y="95" width="22" height="18" rx="2" fill="#1a73e8" opacity="0.6"/>
            <rect x="143" y="95" width="22" height="18" rx="2" fill="#1a73e8" opacity="0.9"/>
            <!-- Windows row 2 -->
            <rect x="55"  y="124" width="22" height="18" rx="2" fill="#1a73e8" opacity="0.5"/>
            <rect x="143" y="124" width="22" height="18" rx="2" fill="#1a73e8" opacity="0.7"/>
            <!-- Door -->
            <rect x="92" y="145" width="36" height="45" rx="3" fill="#0d2847" stroke="#1a73e8" stroke-width="1"/>
            <!-- Door knob -->
            <circle cx="122" cy="168" r="3" fill="#1a73e8"/>
            <!-- Ground line -->
            <line x1="20" y1="190" x2="200" y2="190" stroke="#1a73e8" stroke-width="1.5" stroke-dasharray="4 3"/>
            <!-- Ambulance -->
            <rect x="148" y="165" width="50" height="25" rx="3" fill="#e8f0fe" stroke="#1a73e8" stroke-width="1"/>
            <circle cx="158" cy="192" r="6" fill="#333"/>
            <circle cx="158" cy="192" r="3" fill="#aaa"/>
            <circle cx="188" cy="192" r="6" fill="#333"/>
            <circle cx="188" cy="192" r="3" fill="#aaa"/>
            <rect x="148" y="165" width="20" height="25" rx="3" fill="#c8d8fa" stroke="#1a73e8" stroke-width="1"/>
            <rect x="153" y="171" width="8" height="3" rx="1" fill="#ea4335"/>
            <rect x="156" y="168" width="2" height="9" rx="1" fill="#ea4335"/>
            <!-- Trees -->
            <rect x="18" y="170" width="5" height="20" fill="#2d6a4f"/>
            <ellipse cx="20" cy="165" rx="10" ry="12" fill="#40916c"/>
            <rect x="195" y="172" width="5" height="18" fill="#2d6a4f"/>
            <ellipse cx="197" cy="167" rx="9" ry="11" fill="#40916c"/>
        </svg>

        <div class="anim-title">
            Apna Hospital
            <span class="heartbeat"></span>
        </div>
        <div class="anim-sub">Managed By Jaikey Yadav And Akash Gupta</div>
    </div>

    <!-- ECG Line -->
    <div class="ecg-container">
        <svg class="ecg-svg" viewBox="0 0 800 80" preserveAspectRatio="none">
            <polyline
                points="0,40 50,40 70,40 80,10 90,70 100,40 120,40 140,40 160,40 170,15 180,65 190,40 210,40 230,40 250,40 260,10 270,70 280,40 300,40 320,40 340,40 350,15 360,65 370,40 390,40 410,40 420,10 430,70 440,40 460,40 480,40 490,15 500,65 510,40 530,40 550,40 560,10 570,70 580,40 600,40 620,40 630,15 640,65 650,40 670,40 690,40 700,10 710,70 720,40 740,40 760,40 780,40 800,40"
                fill="none" stroke="#1a73e8" stroke-width="2" opacity="0.6"/>
        </svg>
    </div>
</div>

<!-- RIGHT: Login Form -->
<div class="login-side">
    <div class="login-inner">
        <div class="login-logo">
            <div class="logo-icon">🏥</div>
            <h2>Welcome Back</h2>
            <p>Sign in to your admin account</p>
        </div>

        <?php if($error): ?>
            <div class="alert-danger">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <div class="input-wrap">
                    <span>👤</span>
                    <input type="text" name="username" placeholder="Enter username" required>
                </div>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <span>🔒</span>
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>
            </div>
            <button type="submit" class="login-btn">🔐 Login to Dashboard</button>
        </form>

        <div class="default-hint">
            Default: <code>admin</code> / <code>admin123</code>
        </div>
    </div>
</div>

<script>
// Floating particles generate karo
const container = document.getElementById('particles');
for (let i = 0; i < 30; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    p.style.left     = Math.random() * 100 + '%';
    p.style.width    = (Math.random() * 4 + 2) + 'px';
    p.style.height   = p.style.width;
    p.style.animationDuration  = (Math.random() * 8 + 6) + 's';
    p.style.animationDelay     = (Math.random() * 8) + 's';
    p.style.opacity  = Math.random() * 0.6 + 0.2;
    container.appendChild(p);
}
</script>
</body>
</html>