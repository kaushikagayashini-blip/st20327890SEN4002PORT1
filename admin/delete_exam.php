<?php
session_start();
include '../config/NewConnection.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Get exam ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_exams.php");
    exit();
}
$exam_id = intval($_GET['id']);

// Delete exam
$delete = $conn->query("DELETE FROM exams WHERE id='$exam_id'");
if ($delete) {
    header("Location: manage_exams.php?msg=deleted");
} else {
    echo "❌ Error deleting exam: " . $conn->error;
}
exit();
?>
