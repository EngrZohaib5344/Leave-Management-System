<?php
include('../includes/config.php');
session_start();

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Check if ID is passed
if (!isset($_GET['id'])) {
    header("Location: manage_leaves.php");
    exit();
}

$leave_id = $_GET['id'];

// Delete leave
$query = "DELETE FROM leaves WHERE id = $leave_id";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Leave request deleted successfully!'); window.location='manage_leaves.php';</script>";
} else {
    echo "<script>alert('Error deleting leave request!'); window.location='manage_leaves.php';</script>";
}
?>
