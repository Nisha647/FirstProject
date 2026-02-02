<?php
session_start();
include "../db.php";

if(!isset($_GET['token'])){
    die("Invalid request");
}

$token = $_GET['token'];

// Check token in DB
$stmt = $conn->prepare("SELECT user_id FROM password_resets WHERE token=?");
$stmt->bind_param("s",$token);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    die("Invalid or expired token");
}

$user_id = $result->fetch_assoc()['user_id'];

// Handle form submit
if(isset($_POST['new_password'], $_POST['confirm_password'])){
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if($new !== $confirm){
        echo "<script>alert('Passwords do not match');</script>";
    } else {
        $newHash = password_hash($new, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $update->bind_param("si",$newHash,$user_id);
        $update->execute();

        // Delete used token
        $stmt = $conn->prepare("DELETE FROM password_resets WHERE token=?");
        $stmt->bind_param("s",$token);
        $stmt->execute();

        echo "<script>alert('Password changed successfully!'); window.location.href='login.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<style>
body { font-family: Arial; background:#f4f4f4; }
.box {
    max-width: 400px;
    margin: 100px auto;
    background: white;
    padding: 30px;
    box-shadow: 0 0 8px rgba(0,0,0,0.2);
}
input, button { width: 100%; padding: 12px; margin-top: 10px; }
button { background: #007bff; color: white; border: none; cursor: pointer; }
</style>
</head>
<body>

<div class="box">
<h2>Reset Password</h2>
<form method="post">
<input type="password" name="new_password" placeholder="New Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>
<button type="submit">Reset Password</button>
</form>
</div>

</body>
</html>
