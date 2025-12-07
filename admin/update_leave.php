<?php
include('../includes/config.php');
session_start();

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Check if ID and status are passed
if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: manage_leaves.php");
    exit();
}

$leave_id = $_GET['id'];
$status = $_GET['status'];

// Update leave status
$query = "UPDATE leaves SET status='$status' WHERE id=$leave_id";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Leave status updated to $status!'); window.location='manage_leaves.php';</script>";
} else {
    echo "<script>alert('Error updating leave status!'); window.location='manage_leaves.php';</script>";
}
?>
