<?php
session_start();
include "../db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['doctor_id']) || ($_SESSION['role'] ?? '') !== 'doctor') {
    header("Location: ../login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];
$success = "";
$error = "";

/* ===== FETCH DOCTOR DATA ===== */
$stmt = $conn->prepare("
    SELECT id, name, email, qualifications, gender, image
    FROM doctors
    WHERE id = ?
");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();

/* ===== UPDATE PROFILE ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $qualifications = $_POST['qualifications'];
    $gender = $_POST['gender'];

    /* ===== IMAGE UPLOAD ===== */
    $image = $doctor['image'];
    if (!empty($_FILES['image']['name'])) {

        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $target = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image = $imageName;
        }
    }

    /* ===== UPDATE QUERY ===== */
    $update = $conn->prepare("
        UPDATE doctors
        SET name=?, email=?, qualifications=?, gender=?, image=?
        WHERE id=?
    ");
    if (!$update) {
        die("Prepare failed: " . $conn->error);
    }

    $update->bind_param(
        "sssssi",
        $name,
        $email,
        $qualifications,
        $gender,
        $image,
        $doctor_id
    );

    if ($update->execute()) {
        $success = "Profile updated successfully";

        // refresh data
        $stmt->execute();
        $doctor = $stmt->get_result()->fetch_assoc();
    } else {
        $error = "Profile update failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Profile</title>
<style>
body{font-family:Arial;background:#f4f6f9;padding:20px;}
.box{max-width:650px;margin:auto;background:#fff;padding:25px;border-radius:8px;}
input,select{width:100%;padding:10px;margin:8px 0;}
button{padding:10px 20px;background:#2b6ef6;color:#fff;border:none;border-radius:5px;cursor:pointer;}
.msg{color:green;margin-bottom:10px;}
.err{color:red;margin-bottom:10px;}
img{width:140px;border-radius:6px;margin-bottom:10px;}

/* BACK BUTTON */
.back-btn{
    display:inline-block;
    margin-bottom:15px;
    padding:8px 14px;
    background:#1976ff;
    color:#fff;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="box">
<h2>Doctor Profile</h2>

<!-- BACK BUTTON -->
<div class="back-btn" onclick="goBack()">← Back to Dashboard</div>

<?php if($success): ?><div class="msg"><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="err"><?= $error ?></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <label>Name</label>
    <input type="text" name="name" required
           value="<?= htmlspecialchars($doctor['name']) ?>">

    <label>Email</label>
    <input type="email" name="email"
           value="<?= htmlspecialchars($doctor['email']) ?>">

    <label>Qualifications</label>
    <input type="text" name="qualifications"
           value="<?= htmlspecialchars($doctor['qualifications']) ?>">

    <label>Gender</label>
    <select name="gender">
        <option value="Male" <?= ($doctor['gender']=='Male')?'selected':'' ?>>Male</option>
        <option value="Female" <?= ($doctor['gender']=='Female')?'selected':'' ?>>Female</option>
        <option value="Other" <?= ($doctor['gender']=='Other')?'selected':'' ?>>Other</option>
    </select>

    <label>Profile Image</label><br>
    <?php if($doctor['image']): ?>
        <img src="../uploads/<?= $doctor['image'] ?>">
    <?php endif; ?>
    <input type="file" name="image">

    <br><br>
    <button type="submit">Update Profile</button>
</form>
</div>

<script>
function goBack(){
    window.location.href = "dashboard.php"; // Redirect to doctor dashboard
}
</script>

</body>
</html>
