<?php
include '../db.php';

if(!isset($_GET['id'])) die("No ID specified");
$id = intval($_GET['id']);

// Fetch doctor
$stmt = $conn->prepare("SELECT * FROM doctors WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();

// Fetch departments for dropdown
$departments = $conn->query("SELECT * FROM departments ORDER BY name ASC");

// Handle update
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $department_id = intval($_POST['department_id']);
    $qualifications = $_POST['qualifications'];

    $stmt = $conn->prepare("UPDATE doctors SET name=?, department_id=?, qualifications=? WHERE id=?");
    $stmt->bind_param("sisi",$name,$department_id,$qualifications,$id);
    $stmt->execute();

    header("Location: doctors.php?msg=updated");
    exit;
}
?>

<form method="POST">
    <input type="text" name="name" value="<?= htmlspecialchars($doctor['name']) ?>" required>

    <select name="department_id" required>
        <?php while($dep = $departments->fetch_assoc()): ?>
            <option value="<?= $dep['id'] ?>" <?= $doctor['department_id']==$dep['id']?'selected':'' ?>><?= $dep['name'] ?></option>
        <?php endwhile; ?>
    </select>

    <input type="text" name="qualifications" value="<?= htmlspecialchars($doctor['qualifications']) ?>">

    <button type="submit" name="update">Update Doctor</button>
</form>
