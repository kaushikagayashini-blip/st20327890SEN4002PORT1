<?php
session_start(); // Start the session at the very top

// Check if user is logged in and is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authentication/login.php");
    exit();
}
$username = $_SESSION['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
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
      text-align:center;
    }

    main h1 {
      margin-bottom:30px;
      color:#28a745;
    }

    nav ul {
      list-style:none;
      display:flex;
      flex-wrap:wrap;
      justify-content:center;
      gap:20px;
      margin-bottom:30px;
    }

    nav ul li {
      flex:1 1 200px;
    }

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

    nav ul li a:hover {
      background:#218838;
    }

    h2 { color:#218838; margin-bottom:15px; }
    section { text-align:left; }

    @media(max-width:600px){
      nav ul { flex-direction:column; gap:15px; }
    }
  </style>
</head>
<body>
  <header>Admin Dashboard</header>

  <main>
    <h1>Welcome, <?= htmlspecialchars($username); ?>!</h1>

    <nav>
      <ul>
        <li><a href="manage_students.php">Manage Students</a></li>
        <li><a href="manage_lecturers.php">Manage Lecturers</a></li>
        <li><a href="manage_courses.php">Manage Courses</a></li>
        <li><a href="manage_departments.php">Manage Departments</a></li>
        <li><a href="manage_exams.php">Manage Exams</a></li>
        <li><a href="../authe/logout.php">Logout</a></li>
      </ul>
    </nav>

    <section>
      <h2>Quick Actions</h2>
      <p>⚙️ From here, you can manage students, lecturers, courses, departments, and exams across the system.</p>
    </section>
  </main>
</body>
</html>
