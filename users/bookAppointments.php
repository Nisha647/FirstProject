<?php
session_start();
include "../db.php"; // Database connection

// 1️⃣ Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

// 2️⃣ Get doctor ID from URL
if(!isset($_GET['doctor_id'])){
    echo "Doctor not specified.";
    exit();
}

$doctor_id = intval($_GET['doctor_id']);

// 3️⃣ Fetch doctor info + department
$stmt = $conn->prepare("
    SELECT doctors.*, departments.name AS department_name
    FROM doctors
    JOIN departments ON doctors.department_id = departments.id
    WHERE doctors.id = ?
");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "Doctor not found.";
    exit();
}

$doctor = $result->fetch_assoc();

// 4️⃣ Handle form submission
$message = "";
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $user_id = $_SESSION['user_id'];
    $apt_date = $_POST['apt_date'];
    $apt_time = $_POST['apt_time'];

    // Optional: check if appointment already exists (same user, doctor, date, time)
    $check = $conn->prepare("
        SELECT * FROM appointments 
        WHERE doctor_id=? AND user_id=? AND apt_date=? AND apt_time=?
    ");
    $check->bind_param("iiss", $doctor_id, $user_id, $apt_date, $apt_time);
    $check->execute();
    $check_result = $check->get_result();

    if($check_result->num_rows > 0){
        $message = "You already booked this appointment!";
    } else {
        // Insert appointment
        $stmt = $conn->prepare("
            INSERT INTO appointments (doctor_id, user_id, apt_date, apt_time)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiss", $doctor_id, $user_id, $apt_date, $apt_time);

        if($stmt->execute()){
            $message = "Appointment booked successfully!";
        } else {
            $message = "Error booking appointment: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Appointment | <?php echo htmlspecialchars($doctor['name']); ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{font-family:Arial,sans-serif;background:#f7f7f7;padding:20px;}
.container{max-width:500px;margin:auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
h2{margin-bottom:20px;}
label{display:block;margin:10px 0 5px;}
input[type="date"], input[type="time"]{width:100%;padding:10px;border:1px solid #ccc;border-radius:4px;}
button{margin-top:15px;padding:10px 15px;background:#007bff;color:#fff;border:none;border-radius:4px;cursor:pointer;}
.message{margin-top:15px;color:green;}
</style>
</head>
<body>

<div class="container">
    <h2>Book Appointment with <?php echo htmlspecialchars($doctor['name']); ?></h2>
    <p><strong>Department:</strong> <?php echo htmlspecialchars($doctor['department_name']); ?></p>
    <p><strong>Qualifications:</strong> <?php echo htmlspecialchars($doctor['qualifications']); ?></p>

    <form method="post">
        <label for="apt_date">Appointment Date:</label>
        <input type="date" name="apt_date" id="apt_date" required min="<?php echo date('Y-m-d'); ?>">

        <label for="apt_time">Appointment Time:</label>
        <input type="time" name="apt_time" id="apt_time" required>

        <button type="submit">Book Appointment</button>
    </form>

    <?php if($message != ""): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>
</div>

</body>
</html>
