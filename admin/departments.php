<?php
include '../db.php'; // Adjust path if needed

// Fetch all departments
$result = $conn->query("SELECT * FROM departments ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Departments List</title>
<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    padding:25px 40px;
}
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.add-btn{
    background:#1976ff;
    color:white;
    padding:10px 18px;
    border-radius:6px;
    text-decoration:none;
}
.back-btn{
    background:#1976ff;
    color:white;
    padding:8px 14px;
    border-radius:6px;
    text-decoration:none;
    margin-bottom:15px;
    display:inline-block;
}
table{
    width:100%;
    border-collapse:collapse;
    background:white;
}
th,td{
    padding:14px;
    border-bottom:1px solid #ddd;
}
th{background:#f1f1f1;}
img{
    width:40px;
    height:40px;
    border-radius:4px;
    object-fit:cover;
}
.edit{
    background:#28a745;
    color:white;
    padding:6px 12px;
    border-radius:4px;
    text-decoration:none;
}
.delete{
    background:#dc3545;
    color:white;
    padding:6px 12px;
    border-radius:4px;
    text-decoration:none;
    margin-left:5px;
}
</style>
</head>
<body>

<!-- BACK BUTTON -->
<a href="dashboard.php" class="back-btn">← Back</a>

<div class="header">
    <h2>Departments List</h2>
    <a href="addDepartment.php" class="add-btn">Add Department</a>
</div>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Department Name</th>
    <th>Image</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php if($result && $result->num_rows > 0): ?>
    <?php while($dept = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $dept['id'] ?></td>
            <td><?= htmlspecialchars($dept['name']) ?></td>
            <td>
                <img src="<?= $dept['image'] ? '../uploads/' . htmlspecialchars($dept['image']) : 'https://via.placeholder.com/40' ?>" alt="<?= htmlspecialchars($dept['name']) ?>" width="40" height="40">

            </td>
            <td>
                <a href="editDepartment.php?id=<?= $dept['id'] ?>" class="edit">Edit</a>
                <a href="delete.php?type=department&id=<?= $dept['id'] ?>" class="delete" onclick="return confirm('Delete this department?')">Delete</a>

            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="4" style="text-align:center;">No Departments Found</td>
    </tr>
<?php endif; ?>
</tbody>
</table>

</body>
</html>
