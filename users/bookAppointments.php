<?php
session_start();
include "../db.php";

// 1️⃣ Check if user logged in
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

// Check doctor availability
if($doctor['status'] !== 'available'){
    echo "<p>Doctor is currently on leave or unavailable.</p>";
    exit();
}

// 4️⃣ Generate available time slots
function getAvailableSlots($conn, $doctor, $date){
    $slots = [];
    $shifts = [];

    if(!empty($doctor['shift_start']) && !empty($doctor['shift_end'])){
        $shifts[] = ['start'=>$doctor['shift_start'], 'end'=>$doctor['shift_end']];
    }
    if(!empty($doctor['shift2_start']) && !empty($doctor['shift2_end'])){
        $shifts[] = ['start'=>$doctor['shift2_start'], 'end'=>$doctor['shift2_end']];
    }

    foreach($shifts as $shift){
        $start = strtotime($shift['start']);
        $end = strtotime($shift['end']);

        while($start < $end){
            $time = date("H:i:s", $start);

            // Check how many patients already booked at this time
            $stmt = $conn->prepare("
                SELECT COUNT(*) as cnt FROM appointments
                WHERE doctor_id=? AND apt_date=? AND apt_time=?
            ");
            $stmt->bind_param("iss", $doctor['id'], $date, $time);
            $stmt->execute();
            $count = $stmt->get_result()->fetch_assoc()['cnt'];
            $stmt->close();

            if($count < $doctor['max_patients']){
                $slots[] = $time;
            }

            $start += 30*60; // increment 30 minutes
        }
    }

    return $slots;
}

// 5️⃣ Handle form submission
$message = "";
if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['apt_time'])){
    $user_id = $_SESSION['user_id'];
    $apt_date = $_POST['apt_date'];
    $apt_time = $_POST['apt_time'];

    // Check if slot already full
    $stmt = $conn->prepare("
        SELECT COUNT(*) as cnt FROM appointments
        WHERE doctor_id=? AND apt_date=? AND apt_time=?
    ");
    $stmt->bind_param("iss", $doctor_id, $apt_date, $apt_time);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['cnt'];
    $stmt->close();

    if($count >= $doctor['max_patients']){
        $message = "This time slot is already full!";
    } else {
        // Check if user already booked same slot
        $stmt = $conn->prepare("
            SELECT * FROM appointments
            WHERE doctor_id=? AND user_id=? AND apt_date=? AND apt_time=?
        ");
        $stmt->bind_param("iiss", $doctor_id, $user_id, $apt_date, $apt_time);
        $stmt->execute();
        $check = $stmt->get_result();
        $stmt->close();

        if($check->num_rows > 0){
            $message = "You already booked this appointment!";
        } else {
            $stmt = $conn->prepare("
                INSERT INTO appointments (doctor_id, user_id, apt_date, apt_time)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->bind_param("iiss", $doctor_id, $user_id, $apt_date, $apt_time);
            if($stmt->execute()){
                $message = "Appointment booked successfully!";
            } else {
                $message = "Error booking appointment.";
            }
            $stmt->close();
        }
    }
}

// 6️⃣ Get available slots for selected date
$selected_date = isset($_POST['apt_date']) ? $_POST['apt_date'] : date('Y-m-d');
$available_slots = getAvailableSlots($conn, $doctor, $selected_date);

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
input[type="date"], select{width:100%;padding:10px;border:1px solid #ccc;border-radius:4px;margin-bottom:10px;}
button{padding:10px 15px;background:#007bff;color:#fff;border:none;border-radius:4px;cursor:pointer;margin-top:10px;}
.message{margin-top:15px;color:green;}
.error{color:red;margin-top:10px;}
.back-btn{display:inline-block;margin-bottom:15px;padding:8px 12px;background:#555;color:#fff;border-radius:4px;text-decoration:none;cursor:pointer;}
</style>
</head>
<body>

<div class="container">
<a class="back-btn" href="findDoctors.php">← Back to Doctors</a>
<h2>Book Appointment with <?php echo htmlspecialchars($doctor['name']); ?></h2>
<p><strong>Department:</strong> <?php echo htmlspecialchars($doctor['department_name']); ?></p>
<p><strong>Qualifications:</strong> <?php echo htmlspecialchars($doctor['qualifications']); ?></p>

<form method="post">
<label for="apt_date">Select Date:</label>
<input type="date" name="apt_date" id="apt_date" value="<?php echo $selected_date; ?>" min="<?php echo date('Y-m-d'); ?>" onchange="this.form.submit()">

<?php if(count($available_slots) > 0): ?>
<label for="apt_time">Select Time:</label>
<select name="apt_time" id="apt_time" required>
    <?php foreach($available_slots as $slot): ?>
        <option value="<?php echo $slot; ?>"><?php echo date("h:i A", strtotime($slot)); ?></option>
    <?php endforeach; ?>
</select>
<button type="submit">Book Appointment</button>
<?php else: ?>
<p class="error">No available time slots for this doctor on selected date.</p>
<?php endif; ?>
</form>

<?php if($message != ""): ?>
<p class="message"><?php echo $message; ?></p>
<?php endif; ?>
</div>

</body>
</html>