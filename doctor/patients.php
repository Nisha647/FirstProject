<?php
session_start();
include "../db.php";

// Protect page: only doctor can access
if(($_SESSION['role'] ?? '') !== 'doctor'){
    header("Location: ../index.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'] ?? 0;

// Fetch all patients who have appointments with this doctor
$sql = "
    SELECT DISTINCT u.id, u.fullname, u.email
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    WHERE a.doctor_id = ?
    ORDER BY u.fullname ASC
";

$stmt = $conn->prepare($sql);
if(!$stmt){
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$patients = $stmt->get_result();
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Patients List</title>

<style>
:root{
  --bg:#f6f8fb; --card:#ffffff; --muted:#95a1b3; --accent:#2b6ef6;
  --radius:10px; --pad:14px; --shadow:0 6px 18px rgba(21,30,50,0.06);
  font-family: Inter, system-ui, Arial;
}
body{margin:24px;background:var(--bg);color:#1f2a44}
.container{max-width:1100px;margin:0 auto}
h1{font-size:28px;margin:8px 0 18px}
.controls{
  display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:12px
}
.select, .search{
  box-shadow:var(--shadow);
  border-radius:8px;
  padding:8px 12px;
  background:var(--card);
  border:1px solid rgba(16,24,40,0.06)
}
.select select{border:0;background:transparent;font-size:14px}
.search input{border:0;outline:none;width:220px;background:transparent}
.spacer{flex:1}
.card{
  background:var(--card);
  border-radius:var(--radius);
  box-shadow:var(--shadow);
  padding:12px
}
table{
  width:100%;
  border-collapse:collapse;
  font-size:14px
}
thead th{
  font-weight:700;text-align:left;
  padding:14px 12px;
  border-bottom:1px solid #eef2f7;
  color:#3b4a63
}
tbody td{
  padding:12px;
  border-bottom:1px solid #f1f4f8;
}
tbody tr:last-child td{border-bottom:0}
.btn{
  padding:6px 14px;
  font-size:13px;
  border-radius:6px;
  font-weight:600;
  border:none;
  cursor:pointer
}
.view{background:#1e88e5;color:#fff}
.meta{display:flex;align-items:center;justify-content:space-between;margin-top:10px;font-size:13px;color:var(--muted)}
.pagination{display:flex;gap:8px}
.page{padding:8px 10px;border-radius:6px;background:#fff;border:1px solid rgba(16,24,40,0.06);cursor:pointer}
.page.active{background:var(--accent);color:#fff}

/* BACK BUTTON */
.back-btn{
    display:inline-block;
    margin-bottom:15px;
    padding:8px 14px;
    background:#2b6ef6;
    color:#fff;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
    text-decoration:none;
}

@media(max-width:760px){
  table thead{display:none}
  tbody td{display:block;padding:10px}
  tbody td:before{
    content:attr(data-label)":";
    display:block;
    font-weight:700;
    color:var(--muted);
    margin-bottom:6px
  }
  tbody tr{border-bottom:1px solid #eee;padding-bottom:10px;margin-bottom:10px}
}
</style>
</head>

<body>
<div class="container">

  <h1>Patients List</h1>

  <!-- BACK BUTTON -->
  <div class="back-btn" onclick="goBack()">← Back</div>

  <div class="controls">
    <div class="select card">
      Show
      <select id="showCount">
        <option>10</option>
        <option>25</option>
        <option>50</option>
      </select>
      entries
    </div>
    <div class="spacer"></div>
    <div class="search card">
      <label style="font-size:13px;color:var(--muted);margin-right:8px">Search:</label>
      <input placeholder="Search patients..." oninput="searchPatients()" />
    </div>
  </div>

  <div class="card">
    <table>
      <thead>
        <tr>
          <th>Patient Name</th>
          <th>Email</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="patientBody">
        <?php if($patients && $patients->num_rows > 0): ?>
          <?php while($patient = $patients->fetch_assoc()): ?>
            <tr>
              <td data-label="Patient Name"><?= htmlspecialchars($patient['fullname']); ?></td>
              <td data-label="Email"><?= htmlspecialchars($patient['email']); ?></td>
              <td data-label="Action">
                <button class="btn view" onclick="alert('Viewing <?= htmlspecialchars($patient['fullname']); ?>')">View</button>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="3" style="text-align:center;color:#777;">No patients available</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="meta">
      <div>Showing <?= $patients->num_rows; ?> entries</div>
      <div class="pagination">
        <div class="page active">1</div>
      </div>
    </div>
  </div>
</div>

<script>
function searchPatients(){
  alert("Search (UI only)");
}

function goBack(){
    window.location.href = "dashboard.php"; // Go back to doctor dashboard
}
</script>

</body>
</html>
