<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About - University Management System</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: url('images/university11.jpg') no-repeat center center fixed;
      background-size: cover;
      filter: brightness(0.95);
      margin: 0;
      padding: 0;
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background: rgba(40, 167, 69, 0.95); /* Green with transparency */
      color: #fff;
      text-align: center;
      padding: 20px 0;
      font-size: 28px;
      font-weight: bold;
      box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    }

    main {
      flex: 1;
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    h1, h2 {
      color: #28a745;
    }

    p {
      line-height: 1.6;
      margin-bottom: 20px;
    }

    ul {
      margin-left: 20px;
      margin-bottom: 20px;
    }

    nav {
      text-align: center;
      margin-top: 20px;
    }

    nav a {
      display: inline-block;
      margin: 8px;
      padding: 10px 20px;
      background: #28a745;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      transition: 0.3s;
    }

    nav a:hover {
      background: #218838;
    }

    footer {
      text-align: center;
      background: rgba(40, 167, 69, 0.95);
      color: white;
      padding: 15px 0;
      margin-top: auto;
    }
  </style>
</head>
<body>

<header>University Management System</header>

<main>
  <h1>About Our System</h1>
  <p>
    The <strong>University Management System (UMS)</strong> is a comprehensive platform designed 
    to simplify and automate academic and administrative processes at universities. It integrates 
    students, faculty, and administrators into one centralized system.
  </p>

  <h2> Our Mission</h2>
  <p>
    To enhance the efficiency of educational institutions by providing a secure, user-friendly, 
    and scalable management system that improves productivity and transparency.
  </p>

  <h2> Key Features</h2>
  <ul>
    <li>🎓 Student Enrollment & Records Management</li>
    <li>📚 Course & Curriculum Management</li>
    <li>🧑‍🏫 Faculty & Staff Management</li>
    <li>🗓️ Exam Scheduling & Result Processing</li>
    <li>📊 Attendance & Performance Reports</li>
    <li>💻 Student & Faculty Dashboards</li>
  </ul>

  <h2> Why Choose UMS?</h2>
  <p>
    Our University Management System is designed to meet the needs of modern academic institutions. 
    It reduces paperwork, saves time, improves communication, and enables administrators to make 
    data-driven decisions while students and faculty enjoy a seamless academic experience.
  </p>

  <nav>
    <a href="index.php">Back to Home</a>
    <a href="contact.php">Contact Us</a>
  </nav>
</main>

<footer>
  &copy; <?= date("Y"); ?> University Management System. All Rights Reserved.
</footer>

</body>
</html>
