<?php
session_start();
include '../config/NewConnection.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Get course ID
if (!isset($_GET['id'])) {
    header("Location: manage_courses.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch course data
$result = $conn->query("SELECT * FROM courses WHERE id='$id'");
if ($result->num_rows != 1) {
    echo "Course not found!";
    exit();
}

$course = $result->fetch_assoc();
$error = "";
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_name = trim($_POST['course_name']);

    // Check if course name exists (exclude current course)
    $check = $conn->query("SELECT * FROM courses WHERE course_name='$course_name' AND id!='$id'");
    if ($check->num_rows > 0) {
        $error = "Course name already exists!";
    } else {
        $update = $conn->query("UPDATE courses SET course_name='$course_name' WHERE id='$id'");
        if ($update) {
            $success = "Course updated successfully!";
            $course['course_name'] = $course_name;
        } else {
            $error = "Error updating course: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: #fff;
            padding: 35px 40px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #007bff;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Course</h2>
        <?php if($error) echo "<p class='message error'>$error</p>"; ?>
        <?php if($success) echo "<p class='message success'>$success</p>"; ?>

        <form method="POST" action="">
            <label>Course Name:</label>
            <input type="text" name="course_name" value="<?= htmlspecialchars($course['course_name']); ?>" required>

            <button type="submit">Update Course</button>
        </form>

        <a class="back-link" href="manage_courses.php">⬅ Back to Courses List</a>
    </div>
</body>
</html>
