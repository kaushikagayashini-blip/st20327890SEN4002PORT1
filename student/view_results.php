<?php
session_start();
include '../config/NewConnection.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: ../authe/login.php");
    exit();
}

$student_id = $_SESSION['user_id'] ?? null;

// Fetch results
$sql = "SELECT c.course_name, r.marks 
        FROM results r 
        JOIN courses c ON r.course_id = c.id 
        WHERE r.student_id = '$student_id'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Results</title>
  <style>
    /* General reset */
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      color: #333;
    }

    /* Container */
    .results-container {
      max-width: 700px;
      margin: 80px auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    /* Title */
    .title {
      text-align: center;
      margin-bottom: 20px;
      font-size: 26px;
      color: #1b5e20; /* Dark green */
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      padding: 14px;
      text-align: left;
    }

    th {
      background: #388e3c;
      color: white;
      font-weight: 600;
      font-size: 16px;
    }

    tr:nth-child(even) {
      background: #f1f8f2; /* light green background */
    }

    tr:hover {
      background: #c8e6c9; /* hover green */
    }

    td {
      font-size: 15px;
      border-bottom: 1px solid #ddd;
    }

    /* Back link */
    .back-link {
      display: inline-block;
      margin-top: 20px;
      text-decoration: none;
      color: #388e3c;
      font-weight: 500;
      transition: 0.3s;
    }

    .back-link:hover {
      text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 600px) {
      .results-container {
        margin: 40px 15px;
        padding: 20px;
      }

      table, th, td {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>
  <div class="results-container">
    <h2 class="title">📊 My Results</h2>
    <table>
      <tr><th>Course</th><th>Marks</th></tr>
      <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['course_name']); ?></td>
            <td><?= htmlspecialchars($row['marks']); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="2" style="text-align:center; color:#777;">No results available.</td>
        </tr>
      <?php endif; ?>
    </table>
    <a href="student_dashboard.php" class="back-link">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
