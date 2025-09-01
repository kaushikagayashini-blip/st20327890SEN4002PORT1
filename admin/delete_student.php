<?php
session_start();
include '../config/NewConnection.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Get student ID
if (!isset($_GET['id'])) {
    header("Location: manage_students.php");
    exit();
}

$id = intval($_GET['id']);

// Delete student
$delete = $conn->query("DELETE FROM users WHERE id='$id' AND role='student'");
if ($delete) {
    header("Location: manage_students.php?success=deleted");
    exit();
} else {
    echo "Error deleting student: " . $conn->error;
}
?>
