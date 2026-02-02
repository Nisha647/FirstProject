<?php
session_start();
include('../db.php'); // connect to your database

// Only admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}

// ================== BOOK APPOINTMENT =================
if(isset($_POST['book'])){
    $doctor_id = $_POST['doctor'];
    $patient   = $_POST['patient'];
    $apt_date  = $_POST['date'];
    $status    = 'pending';

    $stmt = $conn->prepare("INSERT INTO appointments (doctor_id, patient_name, apt_date, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $doctor_id, $patient, $apt_date, $status);

    if($stmt->execute()){
        $success = "Appointment booked successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }
}

// ================== FETCH DOCTORS =================
$doctors = $conn->query("SELECT id, fullname FROM users WHERE role='doctor'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Appointment</title>
<style>
*{box-sizing:border-box;font-family:Arial}
body{background:#f5f6fa;padding:20px}
.container{background:#fff;padding:20px;border-radius:6px;box-shadow:0 0 8px rgba(0,0,0,.1)}
h2{margin-bottom:15px}
form select,input{padding:8px;width:100%;border:1px solid #ccc;border-radius:4px;margin-bottom:10px}
.btn{background:#4f6df5;color:#fff;padding:8px 14px;border:none;border-radius:4px;cursor:pointer}
.success{color:green;margin-bottom:10px;font-weight:bold}
.error{color:red;margin-bottom:10px;font-weight:bold}
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}
th{background:#f9fafb;font-size:13px;color:#555}
</style>
</head>
<body>

<div class="container">
    <h2>Create Appointment</h2>

    <?php if(isset($success)) echo "<div class='success'>$success</div>"; ?>
    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <label>Doctor</label>
        <select name="doctor" required>
            <option value="">-- Select Doctor --</option>
            <?php while($row = $doctors->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= $row['fullname'] ?></option>
            <?php endwhile; ?>
        </select>

        <label>Patient Name</label>
        <input type="text" name="patient" required>

        <label>Appointment Date</label>
        <input type="date" name="date" required>

        <button type="submit" name="book" class="btn">Book Appointment</button>
    </form>

    <h3 style="margin-top:20px;">All Appointments</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Doctor</th>
                <th>Patient</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $appointments = $conn->query("SELECT a.id, u.fullname AS doctor, a.patient_name, a.apt_date, a.status 
                                      FROM appointments a 
                                      JOIN users u ON a.doctor_id = u.id 
                                      ORDER BY a.apt_date DESC");

        if($appointments->num_rows > 0){
            $i = 1;
            while($row = $appointments->fetch_assoc()){
                echo "<tr>
                        <td>{$i}</td>
                        <td>{$row['doctor']}</td>
                        <td>{$row['patient_name']}</td>
                        <td>{$row['apt_date']}</td>
                        <td>{$row['status']}</td>
                    </tr>";
                $i++;
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;color:#888'>No Appointments Yet</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</body>
</html>
