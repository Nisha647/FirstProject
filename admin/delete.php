<?php
session_start();
include "../db.php";

// Admin protection
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}

// Validate input
if(!isset($_GET['type']) || !isset($_GET['id'])){
    header("Location: dashboard.php");
    exit();
}

$type = $_GET['type'];
$id   = intval($_GET['id']);

// Decide table based on type
if($type === 'department'){
    $stmt = $conn->prepare("DELETE FROM departments WHERE id=?");
    $redirect = "departments.php";

}elseif($type === 'doctor'){
    $stmt = $conn->prepare("DELETE FROM doctors WHERE id=?");
    $redirect = "doctors.php";

}else{
    die("Invalid delete request");
}

// Execute delete
$stmt->bind_param("i", $id);

if($stmt->execute()){
    header("Location: $redirect?msg=deleted");
    exit();
}else{
    echo "Delete failed!";
}
