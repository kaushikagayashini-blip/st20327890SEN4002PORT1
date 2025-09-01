<?php
session_start();
include '../config/NewConnection.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Handle Add Student form submission
if (isset($_POST['add_student'])) {
    $username = trim($_POST['username']);
    $full_name = trim($_POST['full_name']);
    $password = $_POST['password'];

    if (empty($username) || empty($password) || empty($full_name)) {
        $message = "<p class='error'>All fields are required.</p>";
    } else {
        // Check if username already exists
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<p class='error'>Username already exists. Please choose another.</p>";
        } else {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, full_name, password, role) VALUES (?, ?, ?, 'student')");
            $stmt->bind_param("sss", $username, $full_name, $password_hashed);

            if ($stmt->execute()) {
                $message = "<p class='success'>Student added successfully!</p>";
            } else {
                $message = "<p class='error'>Error: " . $stmt->error . "</p>";
            }
        }
    }
}

// Fetch all students in ascending order by ID
$result = $conn->query("SELECT * FROM users WHERE role='student' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Students</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body { font-family: Arial, sans-serif; background-color: #f2f2f2; margin: 20px; }
    h2, h3 { color: #333; }
    form { background-color: #fff; padding: 20px; border-radius: 8px; width: 400px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 30px; }
    form label { display: block; margin-bottom: 5px; font-weight: bold; }
    form input[type="text"], form input[type="password"] { width: 100%; padding: 8px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ccc; }
    form input[type="submit"] { padding: 10px 20px; background-color: #4CAF50; border: none; color: #fff; font-weight: bold; cursor: pointer; border-radius: 4px; }
    form input[type="submit"]:hover { background-color: #45a049; }
    table { width: 100%; border-collapse: collapse; background-color: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
    table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    table th { background-color: #4CAF50; color: white; }
    table tr:hover { background-color: #f1f1f1; }
    a { color: #1a73e8; text-decoration: none; }
    a:hover { text-decoration: underline; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
  </style>
</head>
<body>
  <h2>Manage Students</h2>

  <!-- Display messages -->
  <?php if(!empty($message)) echo $message; ?>

  <!-- Add Student Form -->
  <h3>Add New Student</h3>
  <form method="post" action="">
    <label>Full Name:</label>
    <input type="text" name="full_name" required>
    <label>Username:</label>
    <input type="text" name="username" required>
    <label>Password:</label>
    <input type="password" name="password" required>
    <input type="submit" name="add_student" value="Add Student">
  </form>

  <!-- Students Table -->
  <table>
    <tr>
      <th>ID</th>
      <th>Full Name</th>
      <th>Username</th>
      <th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['id']); ?></td>
        <td><?= htmlspecialchars($row['full_name']); ?></td>
        <td><?= htmlspecialchars($row['username']); ?></td>
        <td>
          <a href="edit_student.php?id=<?= $row['id']; ?>">Edit</a> | 
          <a href="delete_student.php?id=<?= $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
  <br>
  <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</body>
</html>
