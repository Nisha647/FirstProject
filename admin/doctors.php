<?php
session_start();
include('../db.php'); // DB connection

// Only admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

// ================= HANDLE ADD / EDIT DOCTOR =================
if(isset($_POST['save_doctor'])){
    $name = trim($_POST['name']);
    $department_id = intval($_POST['department_id']);
    $qualifications = trim($_POST['qualifications']);
    $edit_id = $_POST['edit_id'] ?? null; // set if editing

    // Handle image
    $image = $_POST['current_image'] ?? null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = 'doctor_'.time().'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/'.$image);
    }

    if($edit_id){ // EDIT
        $stmt = $conn->prepare("UPDATE doctors SET name=?, department_id=?, qualifications=?, image=? WHERE id=?");
        $stmt->bind_param("sissi", $name, $department_id, $qualifications, $image, $edit_id);
        $stmt->execute();
    } else { // ADD
        $stmt = $conn->prepare("INSERT INTO doctors (name, department_id, qualifications, image, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("siss", $name, $department_id, $qualifications, $image);
        $stmt->execute();
    }

    header("Location: doctors.php");
    exit();
}

// ================= HANDLE DELETE DOCTOR =================
if(isset($_GET['delete'])){
    $delete_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM doctors WHERE id=?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    header("Location: doctors.php");
    exit();
}

// ================= FETCH DOCTORS =================
$doctors = $conn->query("
    SELECT d.*, dep.name AS department_name
    FROM doctors d
    LEFT JOIN departments dep ON d.department_id = dep.id
    ORDER BY d.name ASC
");

// ================= FETCH DEPARTMENTS =================
$departments = $conn->query("SELECT * FROM departments ORDER BY name ASC");

// ================= FETCH DOCTOR FOR EDIT =================
$edit_doctor = null;
if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM doctors WHERE id=?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_doctor = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctors List</title>
<style>
body{font-family:Arial;background:#f4f6f9;padding:20px}
h2{margin-bottom:15px}
.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
.add-btn{background:#1976ff;color:#fff;padding:8px 16px;border-radius:6px;text-decoration:none;font-weight:bold;cursor:pointer}
.back-btn{background:#1976ff;color:#fff;padding:8px 14px;border-radius:6px;display:inline-block;margin-bottom:15px;text-decoration:none;cursor:pointer}
table{width:100%;border-collapse:collapse;background:#fff}
th,td{padding:10px;border:1px solid #ddd;text-align:center}
th{background:#f1f1f1}
.edit{background:#1e7afe;color:#fff;padding:5px 10px;border-radius:4px;text-decoration:none}
.delete{background:#e63946;color:#fff;padding:5px 10px;border-radius:4px;text-decoration:none}
img{width:50px;height:50px;object-fit:cover;border-radius:5px}
.form-box{background:#fff;padding:20px;margin-bottom:20px;border-radius:6px;box-shadow:0 0 8px rgba(0,0,0,.1);display:none;}
input, select{padding:8px;width:100%;margin-bottom:10px;border:1px solid #ccc;border-radius:4px}
.btn{background:#1976ff;color:#fff;padding:8px 14px;border:none;border-radius:4px;cursor:pointer}
.btn:hover{background:#0d5cd3}
.no-data{text-align:center;padding:20px;color:#888;font-style:italic}
</style>
</head>
<body>

<h2><?= $edit_doctor ? 'Edit Doctor' : 'Doctors List' ?></h2>

<!-- BACK BUTTON -->
<div class="back-btn" onclick="goBack()">← Back</div>

<div class="top-bar">
    <div>Total Doctors: <?= $doctors->num_rows ?></div>
    <?php if(!$edit_doctor): ?>
    <div class="add-btn" onclick="toggleForm()">+ Add Doctor</div>
    <?php endif; ?>
</div>

<!-- ADD / EDIT DOCTOR FORM -->
<div class="form-box" id="formBox" style="<?= isset($edit_doctor) ? 'display:block;' : 'display:none;' ?>">
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="edit_id" value="<?= $edit_doctor['id'] ?? '' ?>">
    <input type="hidden" name="current_image" value="<?= $edit_doctor['image'] ?? '' ?>">

    <label>Doctor Name</label>
    <input type="text" name="name" value="<?= $edit_doctor['name'] ?? '' ?>" required>

    <label>Department</label>
    <select name="department_id" required>
        <option value="">-- Select Department --</option>
        <?php
        $departments->data_seek(0); // reset result pointer
        while($dep = $departments->fetch_assoc()): ?>
            <option value="<?= $dep['id'] ?>" <?= (isset($edit_doctor['department_id']) && $edit_doctor['department_id']==$dep['id']) ? 'selected' : '' ?>>
                <?= $dep['name'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Qualifications</label>
    <input type="text" name="qualifications" value="<?= $edit_doctor['qualifications'] ?? '' ?>">

    <?php if($edit_doctor && $edit_doctor['image']): ?>
        <label>Current Photo</label>
        <img src="../uploads/<?= $edit_doctor['image'] ?>" alt="Doctor Photo">
    <?php endif; ?>

    <label><?= $edit_doctor ? 'Change Photo' : 'Photo' ?></label>
    <input type="file" name="image" accept="image/*">

    <button type="submit" name="save_doctor" class="btn"><?= $edit_doctor ? 'Update Doctor' : 'Add Doctor' ?></button>
</form>
</div>

<!-- DOCTORS TABLE -->
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Photo</th>
    <th>Name</th>
    <th>Department</th>
    <th>Qualifications</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php if($doctors->num_rows > 0): ?>
    <?php while($doc = $doctors->fetch_assoc()): ?>
        <tr>
            <td><?= $doc['id'] ?></td>
            <td>
                <img src="../uploads/<?= $doc['image'] ?? 'default.png' ?>" alt="Doctor Photo">
            </td>
            <td><?= $doc['name'] ?></td>
            <td><?= $doc['department_name'] ?? '-' ?></td>
            <td><?= $doc['qualifications'] ?></td>
            <td>
                <a href="doctors.php?edit=<?= $doc['id'] ?>" class="edit">Edit</a>
                <a href="doctors.php?delete=<?= $doc['id'] ?>" class="delete" onclick="return confirm('Are you sure you want to delete this doctor?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="6" class="no-data">No Doctors Found</td>
    </tr>
<?php endif; ?>
</tbody>
</table>

<script>
function toggleForm(){
    const box = document.getElementById('formBox');
    box.style.display = box.style.display === 'block' ? 'none' : 'block';
    if(box.style.display==='block') box.scrollIntoView({behavior:'smooth'});
}

function goBack(){
    window.history.back();
}
</script>

</body>
</html>
