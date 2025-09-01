<?php
session_start();
include '../config/NewConnection.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Handle new department form submission
$addError = "";
$addSuccess = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dept_name'])) {
    $dept_name = trim($_POST['dept_name']);
    if (empty($dept_name)) {
        $addError = "Department name cannot be empty!";
    } else {
        // Check if department already exists
        $check = $conn->query("SELECT * FROM departments WHERE dept_name='$dept_name'");
        if ($check->num_rows > 0) {
            $addError = "Department already exists!";
        } else {
            $insert = $conn->query("INSERT INTO departments (dept_name) VALUES ('$dept_name')");
            if ($insert) {
                $addSuccess = "Department added successfully!";
            } else {
                $addError = "Error adding department: " . $conn->error;
            }
        }
    }
}

// Fetch departments
$result = $conn->query("SELECT * FROM departments");
if (!$result) {
    die("Error fetching departments: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Departments</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <h2>Manage Departments</h2>

  <!-- Add Department Form -->
  <h3>Add New Department</h3>
  <?php if($addError) echo "<p style='color:red;'>$addError</p>"; ?>
  <?php if($addSuccess) echo "<p style='color:green;'>$addSuccess</p>"; ?>
  <form method="POST" action="">
      <label>Department Name:</label>
      <input type="text" name="dept_name" required>
      <button type="submit">Add Department</button>
  </form>
  <hr>

  <!-- Existing Departments -->
  <table border="1" cellpadding="10">
    <tr>
      <th>ID</th><th>Department Name</th><th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id']; ?></td>
        <td><?= htmlspecialchars($row['dept_name']); ?></td>
        <td>
          <a href="edit_department.php?id=<?= $row['id']; ?>">Edit</a> | 
          <a href="delete_department.php?id=<?= $row['id']; ?>">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

  <br>
  <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</body>
</html>
