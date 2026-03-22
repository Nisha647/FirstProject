<?php
session_start();
include('../db.php');

if(isset($_POST['register'])){
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role']; // 'user', 'admin', or 'doctor'

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    if($role === 'doctor'){
        // Check if email exists in doctors table
        $stmt = $conn->prepare("SELECT * FROM doctors WHERE email = ? LIMIT 1");
        if(!$stmt){
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $error = "Email already registered as doctor";
        } else {

            // ✅ FIXED INSERT QUERY
            $stmt = $conn->prepare("INSERT INTO doctors (fullname, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())");
            if(!$stmt){
                die("Prepare failed: " . $conn->error);
            }

            $stmt->bind_param("ssss", $fullname, $email, $hashed_password, $role);

            if($stmt->execute()){
                $_SESSION['doctor_id'] = $conn->insert_id;
                $_SESSION['name'] = $fullname;
                $_SESSION['role'] = 'doctor';
                header("Location: ../doctor/dashboard.php");
                exit;
            } else {
                $error = "Registration failed, try again";
            }
        }

    } else { // user or admin

        // Check if email exists in users table
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        if(!$stmt){
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $error = "Email already registered";
        } else {

            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
            if(!$stmt){
                die("Prepare failed: " . $conn->error);
            }

            $stmt->bind_param("ssss", $fullname, $email, $hashed_password, $role);

            if($stmt->execute()){
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['name'] = $fullname;
                $_SESSION['role'] = $role;

                if($role === 'admin'){
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../users/index.php");
                }
                exit;
            } else {
                $error = "Registration failed, try again";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>
body { background:#f4f6f9; font-family:Arial, sans-serif; }
.form-box{ width:350px; margin:50px auto; background:#fff; padding:30px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
input, select{width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:4px;}
button{width:100%; padding:10px; margin:8px 0; background:#1f3c88; color:#fff; border:none; border-radius:4px; cursor:pointer;}
a{font-size:14px; color:#1f3c88; text-decoration:none;}
.error-msg{color:red; margin-bottom:10px;}
</style>
</head>
<body>

<div class="form-box">
<h2>Register</h2>

<?php if(isset($error)) echo "<p class='error-msg'>$error</p>"; ?>

<form method="POST">
<input type="text" name="fullname" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<select name="role" required>
    <option value="">-- Select Role --</option>
    <option value="user">User</option>
    <option value="admin">Admin</option>
    <option value="doctor">Doctor</option>
</select>

<button name="register">Register</button>

<p style="margin-top:10px;">Already have an account? <a href="login.php">Login</a></p>
</form>

</div>

</body>
</html>