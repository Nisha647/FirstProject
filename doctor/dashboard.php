<?php
session_start();
include "../db.php";

/* ===== PROTECT DOCTOR DASHBOARD ===== */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../index.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

/* ===== FETCH DOCTOR INFO ===== */
$stmt = $conn->prepare("SELECT name FROM doctors WHERE id=?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();

/* ===== DASHBOARD STATS ===== */

// Total appointments
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM appointments WHERE doctor_id=?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$totalAppointments = $stmt->get_result()->fetch_assoc()['total'];

// Future appointments
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM appointments WHERE doctor_id=? AND apt_date >= CURDATE()");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$futureAppointments = $stmt->get_result()->fetch_assoc()['total'];

// Completed appointments
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM appointments WHERE doctor_id=? AND status='Completed'");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$completedAppointments = $stmt->get_result()->fetch_assoc()['total'];

// Total patients
$stmt = $conn->prepare("SELECT COUNT(DISTINCT user_id) AS total FROM appointments WHERE doctor_id=?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$totalPatients = $stmt->get_result()->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Dashboard</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f5f5f5;
}
a{text-decoration:none;color:inherit}

/* SIDEBAR */
.sidebar{
    width:230px;
    height:100vh;
    background:#fff;
    position:fixed;
    padding:20px 10px;
    border-right:1px solid #ddd;
}
.logo{
    font-size:20px;
    font-weight:bold;
    margin-bottom:30px;
}
.menu-item{
    padding:12px 15px;
    margin:8px 0;
    border-radius:6px;
    cursor:pointer;
}
.menu-item:hover,.active{
    background:#e8f0fe;
}
.logout{
    margin-top:40px;
    background:#ff4d2d;
    color:#fff;
    padding:12px;
    text-align:center;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}

/* MAIN */
.main{
    margin-left:250px;
    padding:20px;
}
.dashboard-title{
    font-size:22px;
    color:#009688;
    margin-bottom:20px;
}
.card-container{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}
.card{
    width:230px;
    background:#fff;
    padding:20px;
    border-radius:8px;
    box-shadow:0 0 8px rgba(0,0,0,0.1);
}
.card-title{
    font-size:14px;
    color:#444;
}
.card-number{
    font-size:30px;
    font-weight:bold;
    margin-top:10px;
}
.welcome{
    background:#4CAF50;
    color:#fff;
    padding:8px 15px;
    border-radius:6px;
    float:right;
    font-size:13px;
}

/* BACK BUTTON (ADDED) */
.back-btn{
    display:inline-block;
    background:#1976ff;
    color:#fff;
    padding:8px 14px;
    border-radius:6px;
    cursor:pointer;
    margin-bottom:15px;
    font-size:14px;
}
.back-btn:hover{
    background:#125edb;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">Doctor Appointment</div>

    <div class="menu-item active">🏠 Dashboard</div>
    <div class="menu-item" onclick="goTo('appointments.php')">📅 Appointments</div>
    <div class="menu-item" onclick="goTo('patients.php')">🧑‍🤝‍🧑 Patients</div>
    <div class="menu-item" onclick="goTo('profile.php')">👤 Profile</div>

    <!-- CORRECT PATH -->
    <div class="menu-item" onclick="goTo('../users/change_password.php')">
        🔒 Change Password
    </div>

    <!-- LOGOUT FROM USERS FOLDER -->
    <div class="logout" onclick="logout()">⎋ Logout</div>
</div>

<!-- MAIN -->
<div class="main">

    <!-- BACK BUTTON (ADDED) -->
    <div class="back-btn" onclick="goBackHome()">← Back</div>

    <div class="welcome">Welcome, Dr. <?= htmlspecialchars($doctor['name']) ?></div>

    <div class="dashboard-title">Doctor Dashboard</div>

    <div class="card-container">
        <div class="card">
            <div class="card-title">Total Patients</div>
            <div class="card-number"><?= $totalPatients ?></div>
        </div>

        <div class="card">
            <div class="card-title">Total Appointments</div>
            <div class="card-number"><?= $totalAppointments ?></div>
        </div>

        <div class="card">
            <div class="card-title">Future Appointments</div>
            <div class="card-number"><?= $futureAppointments ?></div>
        </div>

        <div class="card">
            <div class="card-title">Completed Appointments</div>
            <div class="card-number"><?= $completedAppointments ?></div>
        </div>
    </div>
</div>

<script>
function goTo(page){
    window.location.href = page;
}
function logout(){
    window.location.href = "../users/logout.php";
}

/* BACK TO HOME (ADDED) */
function goBackHome(){
    window.location.href = "../users/index.php";
}
</script>

</body>
</html>
