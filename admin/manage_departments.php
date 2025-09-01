<?php
session_start();
include '../config/NewConnection.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Handle form submission to add department
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['dept_name'])) {
    $dept_name = $conn->real_escape_string($_POST['dept_name']);
    $insert = $conn->query("INSERT INTO departments (dept_name) VALUES ('$dept_name')");
    if ($insert) {
        $message = "Department added successfully!";
    } else {
        $error = "Error adding department: " . $conn->error;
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
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f4f7fa; color: #333; }
    h2 { color: #28a745; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    table, th, td { border: 1px solid #ccc; }
    th, td { padding: 10px; text-align: left; }
    th { background: #28a745; color: #fff; }
    a { text-decoration: none; color: #28a745; }
    a:hover { text-decoration: underline; }
    form { margin-bottom: 20px; background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    input[type="text"] { padding: 8px; width: 300px; border: 1px solid #ccc; border-radius: 5px; }
    button { padding: 8px 15px; background: #28a745; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #218838; }
    .message { color: green; margin-bottom: 15px; }
    .error { color: red; margin-bottom: 15px; }
  </style>
</head>
<body>
  <h2>Manage Departments</h2>

  <!-- Add Department Form -->
  <?php if(isset($message)) echo "<p class='message'>$message</p>"; ?>
  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
  <form method="POST" action="">
    <label for="dept_name">New Department Name:</label>
    <input type="text" name="dept_name" id="dept_name" placeholder="Enter department name" required>
    <button type="submit">Add Department</button>
  </form>

  <!-- Departments Table -->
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
