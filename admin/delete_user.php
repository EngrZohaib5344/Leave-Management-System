<?php
include('../includes/config.php');
session_start();

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Check if ID exists
if (!isset($_GET['id'])) {
    header("Location: manage_user.php");
    exit();
}

$user_id = $_GET['id'];

// Delete user
$query = "DELETE FROM users WHERE id = $user_id";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('User deleted successfully!'); window.location='manage_user.php';</script>";
} else {
    echo "<script>alert('Error deleting user!'); window.location='manage_user.php';</script>";
}
?>
