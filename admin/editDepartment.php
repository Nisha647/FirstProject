<?php
session_start();
include '../db.php'; // adjust path if needed

// Only admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}

// Check ID
if(!isset($_GET['id'])){
    die("No department ID specified");
}

$id = intval($_GET['id']);

// Fetch department record
$stmt = $conn->prepare("SELECT * FROM departments WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$dept = $stmt->get_result()->fetch_assoc();

if(!$dept){
    die("Department not found!");
}

// Handle form submission
if(isset($_POST['update'])){
    $name = trim($_POST['name']);
    $image = $dept['image']; // keep current image by default

    // Handle new image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = 'department_'.time().'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/'.$image);
    }

    // Update department
    $stmt = $conn->prepare("UPDATE departments SET name=?, image=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $image, $id);
    $stmt->execute();

    header("Location: departments.php?msg=updated");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Department</title>
<style>
body{font-family:Arial;padding:20px;background:#f4f6f9}
.container{background:#fff;padding:20px;border-radius:8px;max-width:400px;margin:50px auto;box-shadow:0 0 10px rgba(0,0,0,0.1)}
h2{margin-bottom:20px;text-align:center}
input[type=text], input[type=file]{width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:4px}
img{display:block;margin-bottom:10px;width:100px;height:100px;object-fit:cover;border-radius:6px}
button{background:#1976ff;color:#fff;padding:10px 18px;border:none;border-radius:6px;cursor:pointer}
button:hover{background:#0d5cd3}
.back-btn{display:inline-block;margin-bottom:15px;text-decoration:none;color:#fff;background:#1976ff;padding:8px 14px;border-radius:6px}
</style>
</head>
<body>

<a href="departments.php" class="back-btn">← Back</a>

<div class="container">
    <h2>Edit Department</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Department Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($dept['name']) ?>" required>

        <label>Current Image</label>
        <?php if($dept['image']): ?>
            <img src="../uploads/<?= htmlspecialchars($dept['image']) ?>" alt="<?= htmlspecialchars($dept['name']) ?>">
        <?php else: ?>
            <img src="https://via.placeholder.com/100" alt="No Image">
        <?php endif; ?>

        <label>Change Image</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" name="update">Update Department</button>
    </form>
</div>

</body>
</html>
