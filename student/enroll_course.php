<?php
session_start();
include '../config/NewConnection.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: ../authe/login.php");
    exit();
}

$student_id = $_SESSION['user_id'] ?? null;

// Handle enrollment
$enrolled = false;
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $course_id = $_POST['course_id'];
    $conn->query("INSERT INTO enrollments (student_id, course_id) VALUES ('$student_id', '$course_id')");
    $enrolled = true;
}

// Fetch available courses
$courses = $conn->query("SELECT * FROM courses");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enroll Course</title>
  <style>
    /* General reset */
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      color: #333;
    }

    /* Container */
    .enroll-container {
      max-width: 450px;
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

    /* Alerts */
    .alert {
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
      font-size: 14px;
    }
    .alert.success {
      background: #e8f5e9;
      color: #2e7d32;
      border: 1px solid #c8e6c9;
    }

    /* Form */
    .enroll-form {
      display: flex;
      flex-direction: column;
      gap: 15px;
      text-align: left;
    }

    .enroll-form label {
      font-weight: 600;
      margin-bottom: 5px;
    }

    .enroll-form select {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 15px;
      outline: none;
      transition: 0.3s;
    }
    .enroll-form select:focus {
      border-color: #4caf50; /* Green focus */
      box-shadow: 0 0 5px rgba(76, 175, 80, 0.4);
    }

    /* Button */
    .btn {
      padding: 12px;
      background: #4caf50; /* Green */
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn:hover {
      background: #388e3c; /* Darker green */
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
      .enroll-container {
        margin: 40px 15px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="enroll-container">
    <h2 class="title">📚 Enroll in a Course</h2>

    <?php if ($enrolled): ?>
      <div class="alert success">✅ Enrolled successfully!</div>
    <?php endif; ?>

    <form method="POST" class="enroll-form">
      <label for="course_id">Select Course:</label>
      <select name="course_id" id="course_id" required>
        <?php while($row = $courses->fetch_assoc()): ?>
          <option value="<?= $row['id']; ?>"><?= $row['course_name']; ?></option>
        <?php endwhile; ?>
      </select>
      <button type="submit" class="btn">Enroll</button>
    </form>

    <a href="student_dashboard.php" class="back-link">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
