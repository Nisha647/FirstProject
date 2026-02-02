<?php
session_start();
include('../db.php');

// Only allow admin
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

// Filter logic
$filterType = $_GET['filter'] ?? '';
$filterDate = $_GET['date'] ?? '';

$where = [];
$today = date('Y-m-d');

if($filterType === 'today'){
    $where[] = "apt_date='$today'";
}elseif($filterType === 'this_week'){
    $where[] = "YEARWEEK(apt_date,1) = YEARWEEK(CURDATE(),1)";
}elseif($filterType === 'this_month'){
    $where[] = "MONTH(apt_date)=MONTH(CURDATE()) AND YEAR(apt_date)=YEAR(CURDATE())";
}

if(!empty($filterDate)){
    $where[] = "apt_date='$filterDate'";
}

$whereSQL = '';
if(count($where) > 0){
    $whereSQL = "WHERE " . implode(" AND ", $where);
}

// Fetch appointments with patient info
$sql = "SELECT a.id, a.apt_date, a.apt_time, a.status,
               u.fullname AS patient_name, u.email, u.phone
        FROM appointments a
        JOIN users u ON a.user_id = u.id
        $whereSQL
        ORDER BY a.apt_date DESC, a.apt_time DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Appointments</title>
<style>
body{font-family:Arial;background:#f4f6f9;padding:30px;}
h2{ margin-bottom:8px; }
.sub-text{ color:#555; margin-bottom:20px; }
.filter-bar{display:flex;gap:10px;align-items:center;margin-bottom:15px;}
.filter-bar select,input{padding:8px;border:1px solid #ccc;border-radius:4px;}
.btn{padding:8px 14px;border:none;color:#fff;border-radius:4px;cursor:pointer;}
.btn-filter{background:#1976ff;}
.btn-reset{background:#e53935;}
.top-controls{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;}
.search-box input{padding:6px;border:1px solid #ccc;}
table{width:100%;border-collapse:collapse;background:#fff;}
th, td{padding:12px;border:1px solid #ddd;text-align:left;}
th{ background:#f1f1f1; }
.status{background:#1e88e5;color:#fff;padding:4px 10px;border-radius:6px;font-size:13px;}
.view-btn{background:#17a2b8;color:#fff;padding:6px 12px;border-radius:4px;text-decoration:none;font-size:14px;}
.footer{display:flex;justify-content:space-between;margin-top:10px;font-size:14px;}
.pagination span{padding:5px 10px;border:1px solid #ccc;margin-left:4px;background:#fff;}
.pagination .active{background:#1976ff;color:#fff;}

/* Back button */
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
</style>
</head>
<body>

<h2>Appointments</h2>
<p class="sub-text">Select type and date to get the appointments lists</p>

<!-- BACK BUTTON -->
<div class="back-btn" onclick="goBack()">← Back</div>

<!-- FILTER BAR -->
<form method="GET" class="filter-bar">
    <select name="filter">
        <option value="">Select Appointment Date Type</option>
        <option value="today" <?= ($filterType=='today')?'selected':''; ?>>Today</option>
        <option value="this_week" <?= ($filterType=='this_week')?'selected':''; ?>>This Week</option>
        <option value="this_month" <?= ($filterType=='this_month')?'selected':''; ?>>This Month</option>
    </select>

    <input type="date" name="date" value="<?= htmlspecialchars($filterDate); ?>">

    <button type="submit" class="btn btn-filter">Filter</button>
    <a href="appointments.php" class="btn btn-reset">Reset</a>
</form>

<!-- TOP CONTROLS -->
<div class="top-controls">
    <div>
        Show 
        <select>
            <option>10</option>
            <option>25</option>
            <option>50</option>
        </select>
        entries
    </div>

    <div class="search-box">
        Search: <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search appointments">
    </div>
</div>

<!-- TABLE -->
<table id="appointmentsTable">
    <thead>
        <tr>
            <th>APT. NO.</th>
            <th>APT. DATE</th>
            <th>PATIENT NAME</th>
            <th>EMAIL</th>
            <th>PHONE</th>
            <th>STATUS</th>
            <th>ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php if($result && $result->num_rows > 0): 
            $count = 1;
            while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $count++; ?></td>
            <td><?= $row['apt_date'] ?> <?= $row['apt_time'] ?></td>
            <td><?= $row['patient_name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['phone'] ?? '-' ?></td>
            <td><span class="status"><?= ucfirst($row['status']) ?></span></td>
            <td><a class="view-btn" href="view_appointment.php?id=<?= $row['id'] ?>">View</a></td>
        </tr>
        <?php endwhile; else: ?>
        <tr>
            <td colspan="7" style="text-align:center; padding:20px;">
                No Appointments Found
            </td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- FOOTER -->
<div class="footer">
    <div>Showing <?= $result ? $result->num_rows : 0 ?> entries</div>
    <div class="pagination">
        <span>Previous</span>
        <span class="active">1</span>
        <span>Next</span>
    </div>
</div>

<script>
function searchTable(){
    let input = document.getElementById('searchInput').value.toLowerCase();
    let table = document.getElementById('appointmentsTable');
    let trs = table.getElementsByTagName('tr');

    for(let i=1; i<trs.length; i++){
        let tds = trs[i].getElementsByTagName('td');
        let found = false;
        for(let j=0; j<tds.length-1; j++){
            if(tds[j].innerText.toLowerCase().includes(input)){
                found = true; break;
            }
        }
        trs[i].style.display = found ? '' : 'none';
    }
}

function goBack(){
    window.history.back(); // or change to specific page like dashboard.php
    window.location.href = 'dashboard.php';
}
</script>

</body>
</html>
