<?php
// addDoctor.php
session_start();
include 'db.php'; // Make sure this connects to your database

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $department   = $_POST['department'];
    $email        = $_POST['email'];
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password
    $gender       = $_POST['gender'];
    $designation  = $_POST['designation'];
    $qualification = $_POST['qualification'];
    $experience    = $_POST['experience'];
    $specialty     = $_POST['specialty'];
    $bio           = $_POST['bio'];
    $fees          = $_POST['fees'] ?: 0;
    $address       = $_POST['address'];
    $is_active     = isset($_POST['is_active']) ? 1 : 0;

    // Handle file upload
    $photo_path = '';
    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "uploads/doctors/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name = time() . '_' . basename($_FILES['photo']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            $photo_path = $target_file;
        } else {
            $msg = "Failed to upload photo.";
        }
    }

    // Insert into database
    if (!$msg) {
        $stmt = $conn->prepare("INSERT INTO doctors (department, email, password, gender, designation, qualification, experience, specialty, bio, fees, photo, address, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "ssssssssdsisi",
            $department, $email, $password, $gender, $designation, $qualification, $experience, $specialty, $bio, $fees, $photo_path, $address, $is_active
        );

        if ($stmt->execute()) {
            $msg = "Doctor added successfully!";
        } else {
            $msg = "Error: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Doctor</title>
<style>
body{font-family: Arial; background:#f4f6f9; padding:20px;}
.container{background:#fff; padding:25px; border-radius:8px;}
h2{margin-bottom:20px;}
.row{display:flex; gap:20px;}
.col{flex:1;}
label{font-weight:bold; display:block; margin-bottom:6px;}
input, select, textarea{width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;}
textarea{height:90px;}
.btn{background:#1976ff; color:#fff; padding:12px 25px; border:none; border-radius:6px; float:right; cursor:pointer;}
.back{background:#ff5722; color:#fff; padding:10px 18px; border-radius:6px; float:right; margin-left:10px;}
.msg{color:green; margin-bottom:10px;}
</style>
</head>
<body>

<div class="container">
    <a href="doctorDetails.php" class="back">Back</a>
    <h2>Add Doctor</h2>

    <?php if($msg): ?><p class="msg"><?= $msg ?></p><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Select Department *</label>
        <select name="department" required>
            <option value="">Select Department</option>
            <option>Neurology</option>
            <option>Orthopedic</option>
            <option>Dental</option>
            <option>ENT</option>
        </select>

        <div class="row">
            <div class="col">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>
            <div class="col">
                <label>Password *</label>
                <input type="password" name="password" required>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>Gender *</label>
                <select name="gender" required>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>
            <div class="col">
                <label>Designation *</label>
                <input type="text" name="designation" required>
            </div>
        </div>

        <label>Qualification</label>
        <input type="text" name="qualification">

        <label>Experience</label>
        <input type="text" name="experience">

        <div class="row">
            <div class="col">
                <label>Specialty</label>
                <textarea name="specialty"></textarea>
            </div>
            <div class="col">
                <label>Bio</label>
                <textarea name="bio"></textarea>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>Consultation Fees</label>
                <input type="number" name="fees">
            </div>
            <div class="col">
                <label>Upload Doctor Photo</label>
                <input type="file" name="photo">
            </div>
        </div>

        <label>Address</label>
        <textarea name="address"></textarea>

        <p>
            <input type="checkbox" name="is_active" checked> Is Active
        </p>

        <button class="btn">Save</button>
    </form>
</div>

</body>
</html>
