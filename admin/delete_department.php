<?php
session_start();
include '../config/NewConnection.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Get department ID
if (!isset($_GET['id'])) {
    header("Location: manage_departments.php");
    exit();
}

$id = intval($_GET['id']);

// Delete department
$delete = $conn->query("DELETE FROM departments WHERE id='$id'");
if ($delete) {
    header("Location: manage_departments.php?deleted=1");
} else {
    die("Error deleting department: " . $conn->error);
}
