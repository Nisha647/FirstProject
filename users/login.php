<?php
session_start();
include('../db.php');

$error = "";

// ================= LOGIN PROCESS =================
if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // ================= USERS TABLE (ADMIN / USER) =================
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && $result->num_rows === 1){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            // ================= ROLE BASED REDIRECT =================
            if($user['role'] === 'admin'){
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../users/index.php");
            }
            exit();
        } else {
            $error = "Incorrect password";
        }
    } 
    // ================= DOCTORS TABLE =================
    else {
        $stmt = $conn->prepare("SELECT * FROM doctors WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $docResult = $stmt->get_result();

        if($docResult && $docResult->num_rows === 1){
            $doctor = $docResult->fetch_assoc();

            if(password_verify($password, $doctor['password'])){
                $_SESSION['doctor_id'] = $doctor['id'];
                $_SESSION['name'] = $doctor['name'];
                $_SESSION['role'] = 'doctor';

                header("Location: ../doctor/dashboard.php");
                exit();
            } else {
                $error = "Incorrect password";
            }
        } else {
            $error = "User not found";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body { background:#f4f6f9; font-family:Arial, sans-serif; }
.form-box{ width:350px; margin:50px auto; background:#fff; padding:30px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
input{width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:4px;}
button{width:100%; padding:10px; margin:8px 0; background:#1f3c88; color:#fff; border:none; border-radius:4px; cursor:pointer;}
a{font-size:14px; color:#1f3c88; text-decoration:none;}
.error-msg{color:red; margin-bottom:10px;}
</style>
</head>
<body>

<div class="form-box">
<h2>Login</h2>

<?php if($error) { ?>
    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
<?php } ?>

<form method="POST" action="">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>

<p style="margin-top:10px;">No account? <a href="register.php">Register</a></p>
</div>

</body>
</html>
