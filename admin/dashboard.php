<?php
session_start();
include('../db.php'); // make sure db.php points to your doctorAsystem database

// Security check: Only allow admin
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

// Fetch counts from DB
$today = date('Y-m-d');

// Today Appointments
$todayCount = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE apt_date='$today'")->fetch_assoc()['count'];

// Completed Appointments
$completedCount = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status='completed'")->fetch_assoc()['count'];

// Future Appointments
$futureCount = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE apt_date > '$today'")->fetch_assoc()['count'];

// Departments
$deptCount = $conn->query("SELECT COUNT(*) as count FROM departments")->fetch_assoc()['count'];

// Doctors
$docCount = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='doctor'")->fetch_assoc()['count'];

// Admins
$adminCount = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='admin'")->fetch_assoc()['count'];

// Patients / Users
$patientCount = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body{margin:0;font-family:Arial;background:#f4f6fb}
.app{display:grid;grid-template-columns:250px 1fr;min-height:100vh}

/* Sidebar */
.sidebar{background:#fff;padding:20px;box-shadow:0 0 10px rgba(0,0,0,.05)}
.sidebar h3{margin-bottom:20px}
.sidebar a{display:block;padding:10px;color:#333;text-decoration:none;border-radius:6px;margin-bottom:5px}
.sidebar a:hover,.sidebar .active{background:#e8f1ff}

/* Main */
.main{padding:25px}
.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
.welcome{background:#e8fff3;color:#1e8f5a;padding:10px 14px;border-radius:8px;font-weight:bold}
.btn{background:#2f9dff;color:#fff;padding:10px 16px;border-radius:8px;text-decoration:none;font-weight:bold}

/* Back button */
.back-btn{
    background:#1976ff;
    color:#fff;
    padding:8px 14px;
    border-radius:6px;
    display:inline-block;
    margin-bottom:15px;
    cursor:pointer;
}

/* Cards */
.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:15px}
.card{background:#fff;padding:20px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,.05);cursor:pointer;transition:.2s}
.card:hover{transform:translateY(-4px)}
.card h3{margin:0;font-size:14px;color:#666}
.card .value{font-size:26px;font-weight:bold;margin-top:6px}
a.card{text-decoration:none;color:inherit}

/* Metrics */
.metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:15px;margin-top:20px}
.metric{background:#fff;padding:15px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,.05)}
.metric h4{margin:0;font-size:13px;color:#666}
.metric .num{font-size:20px;font-weight:bold}

@media(max-width:900px){
  .cards,.metrics{grid-template-columns:1fr}
  .app{grid-template-columns:1fr}
}
</style>
</head>

<body>

<div class="app">

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>Admin Panel</h3>
    <a class="active" href="#">Dashboard</a>
    <a href="appointments.php">Appointments</a>
    <a href="doctors.php">Doctors</a>
    <a href="patients.php">Patients</a>
    <a href="departments.php">Departments</a>
    <!--<a href="../users/change_password.php">Change Password</a>  Added link -->
    <a href="../users/logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <!-- BACK BUTTON -->
    <div class="back-btn" onclick="goBack()">← Back</div>

    <!-- TOP BAR -->
    <div class="top">
        <div class="welcome">Welcome, <?= $_SESSION['name']; ?> 👋</div>
    </div>

    <!-- CARDS -->
    <div class="cards">
        <a href="appointments.php?filter=today" class="card">
            <h3>Today Appointments</h3>
            <div class="value"><?= $todayCount; ?></div>
        </a>

        <a href="appointments.php?filter=completed" class="card">
            <h3>Completed Appointments</h3>
            <div class="value"><?= $completedCount; ?></div>
        </a>

        <a href="appointments.php?filter=future" class="card">
            <h3>Future Appointments</h3>
            <div class="value"><?= $futureCount; ?></div>
        </a>
    </div>

    <!-- METRICS -->
    <div class="metrics">
        <div class="metric"><h4>Departments</h4><div class="num"><?= $deptCount; ?></div></div>
        <div class="metric"><h4>Doctors</h4><div class="num"><?= $docCount; ?></div></div>
        <div class="metric"><h4>Admins</h4><div class="num"><?= $adminCount; ?></div></div>
        <div class="metric"><h4>Patients</h4><div class="num"><?= $patientCount; ?></div></div>
    </div>

</div>
</div>

<script>
function goBack(){
    window.history.back(); // goes to the previous page
    // OR to a specific page:
    window.location.href = '../users/index.php';
}
</script>

</body>
</html>