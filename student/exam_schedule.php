<?php
session_start();
include '../config/NewConnection.php';

// Check student access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: ../authe/login.php");
    exit();
}

$student_id = $_SESSION['id'];

// Fetch student exam schedule
$result = $conn->query("
    SELECT ex.exam_name, ex.exam_date 
    FROM exams ex
    JOIN courses c ON c.id = ex.course_id
    JOIN enrollments e ON e.course_id = c.id
    WHERE e.student_id = '$student_id'
    ORDER BY ex.exam_date ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Exam Schedule</title>
  <style>
    /* General reset */
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      color: #333;
    }

    /* Container */
    .exam-container {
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
      .exam-container {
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
  <div class="exam-container">
    <h2 class="title">📅 Exam Schedule</h2>
    <table>
      <tr>
        <th>Exam Title</th>
        <th>Date</th>
      </tr>
      <?php if ($result->num_rows > 0): ?>
        <?php while($exam = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($exam['exam_name']); ?></td>
            <td><?= htmlspecialchars($exam['exam_date']); ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="2" style="text-align:center; color:#777;">No exams scheduled.</td>
        </tr>
      <?php endif; ?>
    </table>
    <a href="student_dashboard.php" class="back-link">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
