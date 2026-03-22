<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ========= FETCH USER NAME ========= */
$stmt = $conn->prepare("SELECT fullname FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$user_name = $user['fullname'];
$stmt->close();

/* ========= FETCH APPOINTMENTS ========= */
$sql = "
SELECT 
    a.id,
    a.apt_date,
    a.apt_time,
    IFNULL(a.status,'Pending') AS status,   -- fallback for empty/null
    d.name AS doctor_name,
    dep.name AS department_name
FROM appointments a
JOIN doctors d ON a.doctor_id = d.id
JOIN departments dep ON d.department_id = dep.id
WHERE a.user_id = ?
ORDER BY a.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard | My Appointments</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
body{background:#f4f4f4;padding:25px;}
.name{color:#0a79df;}
.dashboard{display:flex;gap:25px;margin-top:20px;}
.left{width:250px;background:#fff;padding:20px;border-radius:10px;}
.right{flex:1;background:#fff;padding:20px;border-radius:10px;}
.left a{display:block;padding:12px;color:#333;text-decoration:none;cursor:pointer;}
.left a:hover,.left a.active{color:#0a79df;font-weight:bold;}
.section{display:none;}
.section.active{display:block;}
table{width:100%;border-collapse:collapse;margin-top:10px;}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:center;}
th{background:#f1f1f1;}
.status{padding:5px 12px;border-radius:8px;color:#fff;font-size:14px;display:inline-block;}
.Pending{background:#f59e0b;}       /* 🟡 Pending */
.Approved{background:#10b981;}      /* 🟢 Approved */
.Cancelled{background:#ef4444;}     /* 🔴 Cancelled */
.Deleted{background:#6c757d;}       /* ⚫ Deleted */
button{padding:8px 14px;background:#0a79df;color:#fff;border:none;border-radius:6px;cursor:pointer;}
.back-btn{
    background:#1976ff;color:#fff;padding:8px 14px;border-radius:6px;
    display:inline-block;margin-bottom:15px;cursor:pointer;
}
</style>
</head>

<body>

<h2>Hello <span class="name"><?= htmlspecialchars($user_name) ?></span></h2>

<!-- BACK BUTTON -->
<div class="back-btn" onclick="goBack()">← Back</div>

<div class="dashboard">

<!-- LEFT MENU -->
<div class="left">
    <a class="active" onclick="showSection('appointments',this)">📋 My Appointments</a>
    <a href="change_password.php">🔒 Change Password</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<!-- RIGHT CONTENT -->
<div class="right">

<!-- APPOINTMENTS -->
<div id="appointments" class="section active">
<h3>My Appointments</h3>

<table>
<thead>
<tr>
<th>S.N</th>
<th>Doctor</th>
<th>Department</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php if($result->num_rows > 0): 
$i=1; while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($row['doctor_name']) ?></td>
<td><?= htmlspecialchars($row['department_name']) ?></td>
<td><?= $row['apt_date'] ?></td>
<td><?= date("h:i A", strtotime($row['apt_time'])) ?></td>
<td>
<?php 
$status = trim(strtolower($row['status']));
if($status=='pending'): ?>
    <span class="status Pending">🟡 Pending</span>
<?php elseif($status=='approved'): ?>
    <span class="status Approved">🟢 Approved</span>
<?php elseif($status=='cancelled'): ?>
    <span class="status Cancelled">🔴 Cancelled</span>
<?php elseif($status=='deleted'): ?>
    <span class="status Deleted">⚫ Deleted</span>
<?php else: ?>
    <span class="status"><?= htmlspecialchars($row['status']) ?></span>
<?php endif; ?>
</td>
</tr>
<?php endwhile; else: ?>
<tr>
<td colspan="6" style="text-align:center;color:#999;">
No appointments found
</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>

<!-- CHANGE PASSWORD -->
<div id="password" class="section">
<h3>Change Password</h3>
<form method="POST" action="change_password.php">
<input type="password" name="old_password" placeholder="Old Password" required>
<input type="password" name="new_password" placeholder="New Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>
<button type="submit">Change Password</button>
</form>
</div>

</div>
</div>

<script>
function showSection(id,el){
    document.querySelectorAll(".section").forEach(s=>s.classList.remove("active"));
    document.getElementById(id).classList.add("active");

    document.querySelectorAll(".left a").forEach(a=>a.classList.remove("active"));
    el.classList.add("active");
}

function goBack(){
    window.history.back();
}
</script>

</body>
</html>