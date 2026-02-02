<?php
include '../db.php';

$msg = '';

if(isset($_POST['save'])){

    $name = trim($_POST['name']);
    $image = '';

    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
        $targetDir = "../uploads/departments/"; // make sure this folder exists
        if(!is_dir($targetDir)){
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFilePath = $targetDir . $fileName;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)){
            $image = "uploads/departments/" . $fileName; // path relative to project root
        } else {
            $msg = "Failed to upload image.";
        }
    }

    if($name != ''){
        $stmt = $conn->prepare("INSERT INTO departments (name, image) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $image);
        if($stmt->execute()){
            $msg = "Department added successfully!";
        } else {
            $msg = "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $msg = "Please enter department name.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Department</title>
<style>
body{font-family: Arial; background:#f4f6f9; padding:20px;}
.container{background:#fff; padding:25px; border-radius:8px; max-width:500px; margin:auto;}
h2{margin-bottom:20px;}
label{display:block; margin-bottom:6px; font-weight:bold;}
input[type="text"], input[type="file"]{width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; margin-bottom:15px;}
.btn{background:#1976ff; color:#fff; padding:12px 25px; border:none; border-radius:6px; cursor:pointer;}
.back{background:#ff5722; color:#fff; padding:10px 18px; border-radius:6px; text-decoration:none; display:inline-block; margin-bottom:15px;}
.msg{color:green; margin-bottom:15px;}
</style>
</head>
<body>

<div class="container">
    <a href="departments.php" class="back">Back</a>
    <h2>Add Department</h2>

    <?php if($msg): ?>
        <p class="msg"><?= $msg ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Department Name *</label>
        <input type="text" name="name" required>

        <label>Department Image</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" name="save" class="btn">Save</button>
    </form>
</div>

</body>
</html>
