<?php
session_start();
include '../config/NewConnection.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != "lecturer") {
    header("Location: ../authe/login.php");
    exit();
}

$lecturer_id = $_SESSION['user_id'] ?? null;

// Handle form submission
$uploaded = false;
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];
    $marks = $_POST['marks'];

    $conn->query("INSERT INTO results (student_id, course_id, marks) VALUES ('$student_id', '$course_id', '$marks')");
    $uploaded = true;
}

// Fetch lecturer’s courses
$courses = $conn->query("SELECT * FROM courses WHERE lecturer_id = '$lecturer_id'");

// Fetch students
$students = $conn->query("SELECT * FROM users WHERE role='student'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Results</title>
  <style>
    /* General reset */
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      color: #333;
    }

    /* Container */
    .upload-container {
      max-width: 500px;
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

    /* Alerts */
    .alert {
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
      font-size: 14px;
      text-align: center;
    }
    .alert.success {
      background: #e8f5e9;
      color: #2e7d32;
      border: 1px solid #c8e6c9;
    }

    /* Form */
    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      font-weight: 600;
      margin-bottom: 5px;
    }

    select, input[type="number"] {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 15px;
      outline: none;
      transition: 0.3s;
    }
    select:focus, input[type="number"]:focus {
      border-color: #4caf50;
      box-shadow: 0 0 5px rgba(76, 175, 80, 0.4);
    }

    /* Button */
    button {
      padding: 12px;
      background: #4caf50;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #388e3c;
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
      .upload-container {
        margin: 40px 15px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="upload-container">
    <h2 class="title">📤 Upload Results</h2>

    <?php if ($uploaded): ?>
      <div class="alert success">✅ Result uploaded successfully!</div>
    <?php endif; ?>

    <form method="POST">
      <div>
        <label for="student">Student:</label>
        <select name="student_id" id="student" required>
          <?php while($s = $students->fetch_assoc()): ?>
            <option value="<?= $s['id']; ?>"><?= htmlspecialchars($s['username']); ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div>
        <label for="course">Course:</label>
        <select name="course_id" id="course" required>
          <?php while($c = $courses->fetch_assoc()): ?>
            <option value="<?= $c['id']; ?>"><?= htmlspecialchars($c['course_name']); ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div>
        <label for="marks">Marks:</label>
        <input type="number" name="marks" id="marks" required>
      </div>

      <button type="submit">Upload</button>
    </form>

    <a href="lecturer_dashboard.php" class="back-link">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
