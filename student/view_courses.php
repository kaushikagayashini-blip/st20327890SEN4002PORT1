<?php
session_start();
include '../config/NewConnection.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: ../authe/login.php");
    exit();
}

$student_id = $_SESSION['user_id'] ?? null;

// Fetch enrolled courses
$sql = "SELECT c.course_name 
        FROM enrollments e 
        JOIN courses c ON e.course_id = c.id 
        WHERE e.student_id = '$student_id'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Courses</title>
  <style>
    /* General reset */
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      color: #333;
    }

    /* Container */
    .courses-container {
      max-width: 500px;
      margin: 80px auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      text-align: center;
    }

    /* Title */
    .title {
      margin-bottom: 20px;
      font-size: 24px;
      color: #1b5e20; /* Dark green */
    }

    /* Courses list */
    ul.course-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    ul.course-list li {
      background: #e8f5e9; /* Light green background */
      border: 1px solid #c8e6c9;
      padding: 12px;
      margin: 8px 0;
      border-radius: 8px;
      font-size: 16px;
      color: #2e7d32; /* Green text */
      font-weight: 500;
      transition: 0.3s;
    }

    ul.course-list li:hover {
      background: #c8e6c9;
      cursor: pointer;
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
    @media (max-width: 500px) {
      .courses-container {
        margin: 40px 15px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="courses-container">
    <h2 class="title">📖 My Enrolled Courses</h2>

    <?php if ($result->num_rows > 0): ?>
      <ul class="course-list">
        <?php while($row = $result->fetch_assoc()): ?>
          <li><?= $row['course_name']; ?></li>
        <?php endwhile; ?>
      </ul>
    <?php else: ?>
      <p style="color:#777;">No courses enrolled yet.</p>
    <?php endif; ?>

    <a href="student_dashboard.php" class="back-link">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
