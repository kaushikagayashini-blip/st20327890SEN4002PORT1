<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>University Management System</title>
  <style>
    /* General */
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #003366;
      padding: 15px 30px;
    }

    .navbar .logo {
      color: white;
      font-size: 22px;
      font-weight: bold;
    }

    .navbar .nav-links {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
    }

    .navbar .nav-links li {
      margin-left: 20px;
    }

    .navbar .nav-links a {
      color: white;
      text-decoration: none;
      font-size: 16px;
      transition: color 0.3s;
    }

    .navbar .nav-links a:hover {
      color: #ffcc00;
    }

    /* Hero Section */
    .hero {
      text-align: center;
      padding: 80px 20px;
      background: #3c8d84ff;
    }

    .hero h1 {
      font-size: 36px;
      margin-bottom: 20px;
      color: #003366;
    }

    .hero p {
      font-size: 18px;
      margin-bottom: 30px;
      color: #333;
    }

    .hero .btn {
      display: inline-block;
      padding: 12px 25px;
      background: #003366;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      transition: 0.3s;
    }

    .hero .btn:hover {
      background: #ffcc00;
      color: black;
    }

    /* Features Section */
    .features {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
      padding: 50px 20px;
      background: #fff;
    }

    .feature-card {
      background: #f8f8f8;
      padding: 20px;
      border-radius: 10px;
      width: 30%;
      min-width: 250px;
      margin: 10px;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .feature-card:hover {
      transform: translateY(-5px);
    }

    .feature-card h2 {
      margin-bottom: 15px;
      color: #003366;
    }

    .feature-card p {
      font-size: 14px;
      color: #333;
    }

    /* Footer */
    .footer {
      text-align: center;
      background: #003366;
      color: white;
      padding: 15px;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="logo">UMS</div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="authe/register.php">Register</a></li>
      <li><a href="authe/login.php">Login</a></li>
      <li><a href="contact.php">Contact</a></li>
      <li><a href="about.php">About</a></li>
    </ul>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Welcome to University Management System</h1>
    <p>Manage Students, Teachers, Courses, Departments, and Exams with ease.</p>
    <a href="authe/login.php" class="btn">Login Now</a>
  </section>

  <!-- Features Section -->
  <section class="features">
    <div class="feature-card">
      <h2>👨‍🎓 Students</h2>
      <p>Access your courses, results, and profile anytime.</p>
    </div>
    <div class="feature-card">
      <h2>👩‍🏫 Teachers</h2>
      <p>Manage your subjects, students, and exam results.</p>
    </div>
    <div class="feature-card">
      <h2>⚙️ Admin</h2>
      <p>Control departments, users, courses, and exams.</p>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <p>© <?php echo date("Y"); ?> University Management System | All Rights Reserved</p>
  </footer>

</body>
</html>
