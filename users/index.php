<?php
session_start();
include "../db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Appointment | Home</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

/* Top bar */
.top-bar {
    background:#1f3c88;
    color:#fff;
    padding:6px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* Navbar */
.navbar {
    display:flex;
    justify-content:space-between;
    padding:15px 40px;
    background:#fff;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
}
.navbar ul {
    list-style:none;
    display:flex;
    gap:20px;
}
.navbar ul li a {
    text-decoration:none;
    color:#333;
    font-weight:600;
}

/* Hero section with background image */
.hero {
    height:70vh;
    background: url('https://mobisoftinfotech.com/resources/wp-content/uploads/2018/07/Banner-1.png') no-repeat center center;
    background-size: cover;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-direction:column;
    text-align:center;
    color:#fff;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.7);
}

/* Buttons */
.role-btn {
    background:#1f3c88;
    color:#fff;
    padding:6px 12px;
    border-radius:4px;
    text-decoration:none;
}
</style>
</head>
<body>

<!-- ================= TOP BAR ================= -->
<div class="top-bar">
    <div>📞 Call Us: 987987987</div>
    <div>
        <?php if(isset($_SESSION['role'])) { ?>
            Welcome, <b><?= $_SESSION['name']; ?></b> |
            <?php if($_SESSION['role']=='admin') { ?>
                <a class="role-btn" href="../admin/dashboard.php">Admin Panel</a>
            <?php } elseif($_SESSION['role']=='doctor') { ?>
                <a class="role-btn" href="../doctor/dashboard.php">Doctor Panel</a>
            <?php } else { ?>
                <a class="role-btn" href="../users/myappointments.php">My Profile</a>
            <?php } ?>
            | <a href="logout.php" style="color:#fff;">Logout</a>
        <?php } else { ?>
            <a href="login.php" style="color:#fff;">Login</a> |
            <a href="register.php" style="color:#fff;">Register</a>
        <?php } ?>
    </div>
</div>

<!-- ================= NAVBAR ================= -->
<div class="navbar">
    <div><b>🩺 Doctor Appointment</b></div>
    <ul>
        <li><a href="index.php">HOME</a></li>
        <li><a href="departments.php">DEPARTMENTS</a></li>
        <li><a href="findDoctors.php">FIND A DOCTOR</a></li>
        <li><a href="findDoctors.php">BOOK APPOINTMENT</a></li>
        <?php if(($_SESSION['role'] ?? '')==='user') { ?>
            <li><a href="myappointments.php">MY APPOINTMENTS</a></li>
        <?php } ?>
    </ul>
</div>

<!-- ================= HERO ================= -->
<div class="hero">
    <h1>Welcome to Doctor Appointment System</h1>
    <?php if(!isset($_SESSION['role'])) { ?>
        <p style="margin-top:15px;">Please <a href="login.php" style="color:#fff;text-decoration:underline;">Login</a> or <a href="register.php" style="color:#fff;text-decoration:underline;">Register</a> to continue</p>
    <?php } ?>
</div>

<!-- ================= FOOTER ================= -->
<footer style="background:#1f3c88; color:#fff; text-align:center; padding:20px 0; margin-top:40px;">
    <p>&copy; <?= date('Y'); ?> Doctor Appointment System. All rights reserved.</p>
    <p>Contact: info@doctorappointmentsystem.com | Phone: 987987987</p>
</footer>

</body>
</html>
