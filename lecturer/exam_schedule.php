<?php
session_start();
include '../config/NewConnection.php';

// Check if lecturer is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != "lecturer") {
    header("Location: ../authe/login.php");
    exit();
}

// Fetch all exams
$result = $conn->query("SELECT * FROM exams ORDER BY exam_date ASC");
if (!$result) {
    die("Error fetching exams: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Exam Schedule</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9fdf9;
      margin: 20px;
      color: #333;
    }
    h2 {
      color: #28a745;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    table th, table td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    table th {
      background: #28a745;
      color: white;
    }
    table tr:hover {
      background: #f1f1f1;
    }
    a {
      text-decoration: none;
      color: #28a745;
      font-weight: bold;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <h2>Exam Schedule</h2>

  <table>
    <tr>
      <th>Exam Title</th>
      <th>Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['title']); ?></td>
        <td><?= htmlspecialchars($row['exam_date']); ?></td>
      </tr>
    <?php endwhile; ?>
  </table>

  <br>
  <a href="lecturer_dashboard.php">⬅ Back to Dashboard</a>
</body>
</html>
