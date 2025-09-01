<?php
session_start();
include '../config/NewConnection.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Handle Add Exam form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exam_name'], $_POST['exam_date'])) {
    $exam_name = $conn->real_escape_string($_POST['exam_name']);
    $exam_date  = $conn->real_escape_string($_POST['exam_date']);

    $insert = $conn->query("INSERT INTO exams (exam_name, exam_date) VALUES ('$exam_name', '$exam_date')");
    if ($insert) {
        $message = "✅ Exam added successfully!";
    } else {
        $error = "❌ Error adding exam: " . $conn->error;
    }
}

// Fetch exams
$result = $conn->query("SELECT * FROM exams");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Exams</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f4f7fa; color: #333; }
    h2 { color: green; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    table, th, td { border: 1px solid #ccc; }
    th, td { padding: 10px; text-align: left; }
    th { background: green; color: #fff; }
    a { text-decoration: none; color: green; }
    a:hover { text-decoration: underline; }
    form { margin-bottom: 20px; background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    input[type="text"], input[type="date"] { padding: 8px; width: 250px; border: 1px solid #ccc; border-radius: 5px; margin-right: 10px; }
    button { padding: 8px 15px; background: green; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: darkgreen; }
    .message { color: green; margin-bottom: 15px; }
    .error { color: red; margin-bottom: 15px; }
  </style>
</head>
<body>
  <h2>Manage Exams</h2>

  <!-- Add Exam Section -->
  <?php if(isset($message)) echo "<p class='message'>$message</p>"; ?>
  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
  <form method="POST" action="">
    <label for="exam_name">Exam Name:</label>
    <input type="text" name="exam_name" id="exam_name" placeholder="Enter exam name" required>

    <label for="exam_date">Date:</label>
    <input type="date" name="exam_date" id="exam_date" required>

    <button type="submit">Add Exam</button>
  </form>

  <!-- Exam Table -->
  <table>
    <tr>
      <th>ID</th><th>Exam Name</th><th>Date</th><th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id']; ?></td>
        <td><?= htmlspecialchars($row['exam_name']); ?></td>
        <td><?= htmlspecialchars($row['exam_date']); ?></td>
        <td>
          <a href="edit_exam.php?id=<?= $row['id']; ?>">Edit</a> | 
          <a href="delete_exam.php?id=<?= $row['id']; ?>">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

  <br>
  <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</body>
</html>
