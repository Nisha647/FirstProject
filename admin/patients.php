<?php
include '../db.php'; // database connection

// ================= FETCH DOCTORS =================
$doctorResult = $conn->query("SELECT id, name FROM doctors");
if(!$doctorResult){
    die("Doctor Query Error: " . $conn->error);
}

// ================= FILTER INPUT =================
$doctor_id = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
$search    = isset($_GET['search']) ? trim($_GET['search']) : '';

// ================= MAIN QUERY =================
$sql = "SELECT 
            u.id,
            u.fullname AS name,
            u.email,
            d.name AS doctor_name,
            MAX(CONCAT(a.apt_date,' ',a.apt_time)) AS latest_appointment
        FROM users u
        INNER JOIN appointments a ON u.id = a.user_id
        LEFT JOIN doctors d ON a.doctor_id = d.id
        WHERE a.status IN ('pending','confirmed')";

if ($doctor_id > 0) {
    $sql .= " AND a.doctor_id = $doctor_id";
}

if ($search !== '') {
    $search_safe = $conn->real_escape_string($search);
    $sql .= " AND (u.fullname LIKE '%$search_safe%' OR u.email LIKE '%$search_safe%')";
}

$sql .= " GROUP BY u.id
          ORDER BY latest_appointment DESC";

$patientResult = $conn->query($sql);
if(!$patientResult){
    die("Patient Query Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patients List</title>
<style>
body{font-family:Arial;background:#f4f6f9;padding:20px;}
.container{background:#fff;padding:25px;border-radius:8px;}
h2{margin-bottom:15px;}
.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;}
select,input{padding:8px;border:1px solid #ccc;border-radius:6px;margin-right:10px;}
.filter-btn{background:#1e88e5;color:#fff;border:none;padding:9px 16px;border-radius:6px;cursor:pointer;}
table{width:100%;border-collapse:collapse;margin-top:15px;}
th,td{border:1px solid #ddd;padding:10px;text-align:left;}
th{background:#f1f1f1;}
.action-btn{background:#1976ff;color:#fff;padding:6px 12px;border-radius:5px;text-decoration:none;}
.footer{margin-top:10px;color:#555;}

/* BACK BUTTON STYLE */
.back-btn{
    background:#1976ff;
    color:#fff;
    padding:8px 14px;
    border-radius:6px;
    display:inline-block;
    margin-bottom:15px;
    cursor:pointer;
    text-decoration:none;
}
.back-btn:hover{
    background:#125ecc;
}
</style>
</head>
<body>

<div class="container">

<!-- BACK BUTTON -->
<a href="javascript:history.back()" class="back-btn">← Back</a>

<h2>Patients with Appointments</h2>

<!-- FILTER FORM -->
<form method="GET" class="top">
    <label>Select Doctor to list its Patients:</label>
    <select name="doctor_id">
        <option value="0">All Doctors</option>
        <?php while($doc = $doctorResult->fetch_assoc()): ?>
            <option value="<?= $doc['id'] ?>" <?= ($doctor_id==$doc['id'])?'selected':'' ?>>
                <?= htmlspecialchars($doc['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <input type="text" name="search" placeholder="Search by name or email" value="<?= htmlspecialchars($search) ?>">
    <button class="filter-btn">Filter</button>
</form>

<!-- PATIENTS TABLE -->
<table>
<thead>
<tr>
    <th>PATIENT NAME</th>
    <th>EMAIL</th>
    <th>AGE</th>
    <th>PHONE</th>
    <th>DOCTOR</th>
    <th>LATEST APPOINTMENT</th>
    <th>ACTION</th>
</tr>
</thead>
<tbody>
<?php if($patientResult->num_rows > 0): ?>
    <?php while($p = $patientResult->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= htmlspecialchars($p['email']) ?></td>
        <td>N/A</td>
        <td>N/A</td>
        <td><?= $p['doctor_name'] ?: 'N/A' ?></td>
        <td><?= $p['latest_appointment'] ?: 'N/A' ?></td>
        <td>
            <a class="action-btn" href="appointments.php?patient_id=<?= $p['id'] ?>">View Appointments</a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="7">No patients with appointments found.</td></tr>
<?php endif; ?>
</tbody>
</table>

<div class="footer">
Showing <?= $patientResult->num_rows ?> patients
</div>

</div>

</body>
</html>