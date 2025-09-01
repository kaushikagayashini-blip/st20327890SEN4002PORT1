<?php
session_start();
include '../config/NewConnection.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Get exam ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_exams.php");
    exit();
}
$exam_id = intval($_GET['id']);

// Fetch exam details
$exam = $conn->query("SELECT * FROM exams WHERE id = '$exam_id'")->fetch_assoc();
if (!$exam) {
    die("❌ Exam not found.");
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exam_name'], $_POST['exam_date'])) {
    $exam_name = $conn->real_escape_string($_POST['exam_name']);
    $exam_date = $conn->real_escape_string($_POST['exam_date']);

    $update = $conn->query("UPDATE exams SET exam_name='$exam_name', exam_date='$exam_date' WHERE id='$exam_id'");
    if ($update) {
        header("Location: manage_exams.php?msg=updated");
        exit();
    } else {
        $error = "❌ Error updating exam: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Exam</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f4f7fa; }
    h2 { color: green; }
    form { background: #fff; padding: 20px; border-radius: 8px; width: 400px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    input[type="text"], input[type="date"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
    button { padding: 10px 15px; background: green; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: darkgreen; }
    .error { color: red; }
  </style>
</head>
<body>
  <h2>Edit Exam</h2>
  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
  <form method="POST">
    <label>Exam Name:</label>
    <input type="text" name="exam_name" value="<?= htmlspecialchars($exam['exam_name']); ?>" required>

    <label>Exam Date:</label>
    <input type="date" name="exam_date" value="<?= htmlspecialchars($exam['exam_date']); ?>" required>

    <button type="submit">Update Exam</button>
  </form>
  <br>
  <a href="manage_exams.php">⬅ Back</a>
</body>
</html>
