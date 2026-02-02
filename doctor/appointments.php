<?php
session_start();
include "../db.php";

// Protect page
if(($_SESSION['role'] ?? '') !== 'doctor'){
    header("Location: ../index.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

/* ===== UPDATE STATUS ===== */
if(isset($_GET['status'], $_GET['id'])){
    $apt_id = (int)$_GET['id'];
    $status = $_GET['status'];

    if(in_array($status, ['Pending','Approved','Cancelled'])){
        // Update DB
        $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=? AND doctor_id=?");
        $stmt->bind_param("sii", $status, $apt_id, $doctor_id);
        if(!$stmt->execute()){
            die("Error updating status: ".$stmt->error);
        }
        $stmt->close();

        // Redirect to same page to show updated status
        header("Location: appointments.php");
        exit();
    }
}

// Fetch appointments with current DB status
$stmt = $conn->prepare("
    SELECT a.*, u.fullname, u.email
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    WHERE a.doctor_id = ?
    ORDER BY a.apt_date ASC, a.apt_time ASC
");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$appointments = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Appointments Dashboard</title>
<style>
body{margin:0;font-family:Arial;background:#f5f5f5;}
.container{max-width:1200px;margin:auto;padding:20px;}
h1{color:#009688;}
.back-btn{
    background:#1976ff;color:#fff;padding:8px 14px;border-radius:6px;
    display:inline-block;margin-bottom:15px;cursor:pointer;
}
.card{background:#fff;padding:20px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.05);}
table{width:100%;border-collapse:collapse;}
th,td{padding:12px;border-bottom:1px solid #eee;}
.status-btn{padding:5px 10px;border-radius:5px;font-size:12px;font-weight:bold;margin-right:5px;cursor:pointer;border:none;}
.pending{background:#e7f3ff;color:#1157d1;}
.approved{background:#e6f7f1;color:#0d9a7b;}
.cancelled{background:#fff0f0;color:#d64545;}
</style>
</head>

<body>
<div class="container">

<h1>Appointments Dashboard</h1>
<div class="back-btn" onclick="goBack()">← Back</div>

<div class="card">
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Date</th>
    <th>Time</th>
    <th>Patient</th>
    <th>Status (Doctor Action)</th>
</tr>
</thead>

<tbody>
<?php if($appointments->num_rows>0): ?>
    <?php while($apt = $appointments->fetch_assoc()): ?>
    <tr>
        <td><?= $apt['id']; ?></td>
        <td><?= $apt['apt_date']; ?></td>
        <td><?= $apt['apt_time']; ?></td>
        <td><?= htmlspecialchars($apt['fullname']); ?></td>
        <td>
            <!-- Show current DB status first -->
            <span style="margin-right:10px;font-weight:bold;">
                Current: 
                <?php 
                    $current = $apt['status'];
                    if($current=='Pending') echo "🟡 Pending";
                    elseif($current=='Approved') echo "🟢 Approved";
                    elseif($current=='Cancelled') echo "🔴 Cancelled";
                    else echo $current;
                ?>
            </span>
            <!-- Buttons to update status -->
            <a href="?id=<?= $apt['id']; ?>&status=Pending"><button class="status-btn pending">Pending</button></a>
            <a href="?id=<?= $apt['id']; ?>&status=Approved"><button class="status-btn approved">Approved</button></a>
            <a href="?id=<?= $apt['id']; ?>&status=Cancelled" onclick="return confirm('Cancel this appointment?')">
                <button class="status-btn cancelled">Cancel</button>
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="5" style="text-align:center;color:#777;">No appointments found</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

</div>

<script>
function goBack(){
    window.location.href = "dashboard.php";
}
</script>

</body>
</html>
