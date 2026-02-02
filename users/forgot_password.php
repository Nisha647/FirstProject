<?php
session_start();
include "../db.php"; // database connection

if(isset($_POST['email'])){
    $email = $_POST['email'];

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0){
        echo "<script>alert('Email not found!');</script>";
    } else {
        $user = $result->fetch_assoc();
        $user_id = $user['id'];

        // Generate token
        $token = bin2hex(random_bytes(16));

        // Insert token in password_resets table
        $stmt = $conn->prepare("INSERT INTO password_resets (user_id, token) VALUES (?, ?)");
        $stmt->bind_param("is",$user_id,$token);
        $stmt->execute();

        // Prepare reset link (change domain as needed)
        $reset_link = "http://localhost/yourproject/users/reset_password.php?token=".$token;

        // Send email (for demo we will use alert)
        // You can replace with mail() function in real project
        echo "<script>alert('Reset link: $reset_link');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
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
<h2>Forgot Password</h2>
<p>Enter your registered email</p>

<form method="post">
<input type="email" name="email" placeholder="Email Address" required>
<button type="submit">Send Reset Link</button>
</form>

<p style="margin-top:15px;">
<a href="login.php">Back to Login</a>
</p>
</div>

</body>
</html>
