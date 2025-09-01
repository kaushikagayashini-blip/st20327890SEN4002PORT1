<?php
session_start();
include '../config/NewConnection.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Handle Add Course form submission
if (isset($_POST['add_course'])) {
    $course_name = trim($_POST['course_name']);

    if (empty($course_name)) {
        $message = "<p class='error'>Course name cannot be empty.</p>";
    } else {
        // Check if course already exists
        $check = $conn->prepare("SELECT id FROM courses WHERE course_name = ?");
        $check->bind_param("s", $course_name);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<p class='error'>Course already exists.</p>";
        } else {
            $stmt = $conn->prepare("INSERT INTO courses (course_name) VALUES (?)");
            $stmt->bind_param("s", $course_name);

            if ($stmt->execute()) {
                $message = "<p class='success'>Course added successfully!</p>";
            } else {
                $message = "<p class='error'>Error: " . $stmt->error . "</p>";
            }
        }
    }
}

// Fetch all courses in ascending order
$result = $conn->query("SELECT * FROM courses ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Courses</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
        margin: 20px;
    }
    h2, h3 {
        color: #333;
    }
    form {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        width: 400px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    form label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }
    form input[type="text"] {
        width: 100%;
        padding: 8px;
        margin-bottom: 15px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }
    form input[type="submit"] {
        padding: 10px 20px;
        background-color: #4CAF50;
        border: none;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
        border-radius: 4px;
    }
    form input[type="submit"]:hover {
        background-color: #45a049;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
    }
    table th, table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    table th {
        background-color: #4CAF50;
        color: white;
    }
    table tr:hover {
        background-color: #f1f1f1;
    }
    a {
        color: #1a73e8;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
    .success {
        color: green;
        font-weight: bold;
    }
    .error {
        color: red;
        font-weight: bold;
    }
  </style>
</head>
<body>
  <h2>Manage Courses</h2>

  <!-- Display messages -->
  <?php if(!empty($message)) echo $message; ?>

  <!-- Add Course Form -->
  <h3>Add New Course</h3>
  <form method="post" action="">
    <label>Course Name:</label>
    <input type="text" name="course_name" required>
    <input type="submit" name="add_course" value="Add Course">
  </form>

  <!-- Courses Table -->
  <table>
    <tr>
      <th>ID</th>
      <th>Course Name</th>
      <th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['id']); ?></td>
        <td><?= htmlspecialchars($row['course_name']); ?></td>
        <td>
          <a href="edit_course.php?id=<?= $row['id']; ?>">Edit</a> | 
          <a href="delete_course.php?id=<?= $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
  <br>
  <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</body>
</html>
