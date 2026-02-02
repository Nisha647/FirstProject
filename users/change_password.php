<?php
session_start();
include "../db.php";

$error = "";
$success = "";

// ===== PROTECT PAGE =====
if (!isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

$role = $_SESSION['role'];

// Determine table and ID column
if ($role === 'doctor') {
    $table = 'doctors';
    $id_column = 'id';
    $id = $_SESSION['doctor_id'];
} elseif ($role === 'user') {
    $table = 'users';
    $id_column = 'id';
    $id = $_SESSION['user_id'];
} else {
    header("Location: ../index.php");
    exit();
}

// ===== HANDLE FORM SUBMISSION =====
if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($new !== $confirm) {
        $error = "New password and confirm password do not match!";
    } else {
        // Fetch current password
        $stmt = $conn->prepare("SELECT password FROM $table WHERE $id_column=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user || !password_verify($current, $user['password'])) {
            $error = "Current password is incorrect!";
        } else {
            // Update new password
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE $table SET password=? WHERE $id_column=?");
            $update->bind_param("si", $hash, $id);
            if ($update->execute()) {
                $success = "Password changed successfully!";
            } else {
                $error = "Failed to update password!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password</title>
<style>
body{font-family:Arial;margin:0;padding:0;background:#f5f5f5;}
.container{max-width:500px;margin:50px auto;padding:20px;background:#fff;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,.1);}
h2{color:#009688;margin-bottom:20px;}
input{width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:5px;}
button{padding:12px 20px;background:#009688;color:#fff;border:none;border-radius:5px;cursor:pointer;}
.error{background:#ffdddd;color:#d8000c;padding:10px;margin-bottom:15px;border-radius:5px;}
.success{background:#ddffdd;color:#007a00;padding:10px;margin-bottom:15px;border-radius:5px;}
.back-btn{
    background:#1976ff;
    color:#fff;
    padding:8px 14px;
    border-radius:6px;
    display:inline-block;
    margin-bottom:15px;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="container">
    <h2>Change Password</h2>

    <!-- BACK BUTTON -->
    <div class="back-btn" onclick="goBack()">← Back</div>

    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <?php if($success) echo "<div class='success'>$success</div>"; ?>

    <form method="POST">
        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" name="change_password">Change Password</button>
    </form>
</div>

<script>
function goBack(){
    window.location.href = " myappointments.php"; // Home page or dashboard
}
</script>

</body>
</html>
