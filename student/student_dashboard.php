<?php
session_start();
include '../config/NewConnection.php'; // Database connection

// Check student access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: ../authentication/login.php");
    exit();
}

$student_id = $_SESSION['id'] ?? null;

// Fetch enrolled courses using prepared statement
$stmt_courses = $conn->prepare("
    SELECT c.course_name
    FROM courses c
    JOIN enrollments e ON c.id = e.course_id
    WHERE e.student_id = ?
");
$stmt_courses->bind_param("i", $student_id);
$stmt_courses->execute();
$enrolled_courses = $stmt_courses->get_result();

// Fetch upcoming exams using prepared statement
$stmt_exams = $conn->prepare("
    SELECT c.course_name, ex.title AS exam_name, ex.exam_date
    FROM exams ex
    JOIN courses c ON c.id = ex.course_id
    JOIN enrollments e ON e.course_id = c.id
    WHERE e.student_id = ? AND ex.exam_date >= CURDATE()
    ORDER BY ex.exam_date ASC
");
$stmt_exams->bind_param("i", $student_id);
$stmt_exams->execute();
$upcoming_exams = $stmt_exams->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        /* Reset and base styles */
        * { margin:0; padding:0; box-sizing:border-box; font-family: Arial, sans-serif; }
        body { background:#f4f7fa; color:#333; }

        header {
            background:#28a745;
            color:#fff;
            padding:20px 0;
            text-align:center;
            font-size:28px;
            font-weight:bold;
            box-shadow:0 4px 6px rgba(0,0,0,0.1);
        }

        main {
            max-width:900px;
            margin:40px auto;
            padding:20px;
            background:#fff;
            border-radius:10px;
            box-shadow:0 4px 8px rgba(0,0,0,0.1);
        }

        main h1 {
            margin-bottom:30px;
            color:#28a745;
            text-align:center;
        }

        nav ul {
            list-style:none;
            display:flex;
            flex-wrap:wrap;
            justify-content:center;
            gap:20px;
            margin-bottom:30px;
        }

        nav ul li { flex:1 1 200px; }

        nav ul li a {
            display:block;
            text-decoration:none;
            padding:15px 20px;
            background:#28a745;
            color:#fff;
            border-radius:8px;
            font-weight:bold;
            transition:0.3s;
            text-align:center;
        }

        nav ul li a:hover { background:#218838; }

        h2 { color:#218838; margin-bottom:15px; }
        section { text-align:left; }
        ul.course-list, ul.exam-list { list-style:none; margin-bottom:30px; }
        ul.course-list li, ul.exam-list li {
            background:#e6f4ea;
            margin-bottom:10px;
            padding:10px 15px;
            border-radius:6px;
        }

        @media(max-width:600px){
            nav ul { flex-direction:column; gap:15px; }
        }
    </style>
</head>
<body>
    <header>Student Dashboard</header>

    <main>
        <h1>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</h1>

        <nav>
            <ul>
                <li><a href="enroll_course.php">Enroll in Course</a></li>
                <li><a href="view_courses.php">View My Courses</a></li>
                <li><a href="exam_schedule.php">Exam Schedule</a></li>
                <li><a href="view_results.php">View Results</a></li>
                <li><a href="../authe/logout.php">Logout</a></li>
            </ul>
        </nav>

        <section>
            <h2>My Enrolled Courses</h2>
            <ul class="course-list">
                <?php
                if ($enrolled_courses && $enrolled_courses->num_rows > 0) {
                    while($course = $enrolled_courses->fetch_assoc()) {
                        echo "<li>" . htmlspecialchars($course['course_name']) . "</li>";
                    }
                } else {
                    echo "<li>No courses enrolled yet.</li>";
                }
                ?>
            </ul>

            <h2>Upcoming Exams</h2>
            <ul class="exam-list">
                <?php
                if ($upcoming_exams && $upcoming_exams->num_rows > 0) {
                    while($exam = $upcoming_exams->fetch_assoc()) {
                        echo "<li><strong>" . htmlspecialchars($exam['exam_name']) . "</strong> - "
                             . htmlspecialchars($exam['course_name']) . " ("
                             . date("d M Y", strtotime($exam['exam_date'])) . ")</li>";
                    }
                } else {
                    echo "<li>No upcoming exams.</li>";
                }
                ?>
            </ul>
        </section>
    </main>
</body>
</html>
