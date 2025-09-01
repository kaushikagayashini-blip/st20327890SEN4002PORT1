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

// Fetch department
$result = $conn->query("SELECT * FROM departments WHERE id='$id'");
if ($result->num_rows != 1) {
    die("Department not found!");
}

$department = $result->fetch_assoc();
$error = "";
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dept_name = trim($_POST['dept_name']);

    // Check duplicate
    $check = $conn->query("SELECT * FROM departments WHERE dept_name='$dept_name' AND id!='$id'");
    if ($check->num_rows > 0) {
        $error = "Department name already exists!";
    } else {
        $update = $conn->query("UPDATE departments SET dept_name='$dept_name' WHERE id='$id'");
        if ($update) {
            $success = "Department updated successfully!";
            $department['dept_name'] = $dept_name;
        } else {
            $error = "Error updating department: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Department</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Edit Department</h2>
    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
    <?php if($success) echo "<p style='color:green;'>$success</p>"; ?>

    <form method="POST" action="">
        <label>Department Name:</label>
        <input type="text" name="dept_name" value="<?= htmlspecialchars($department['dept_name']); ?>" required><br><br>
        <button type="submit">Update Department</button>
    </form>

    <br>
    <a href="manage_departments.php">⬅ Back to Departments List</a>
</body>
</html>
