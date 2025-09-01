<?php
session_start();
include '../config/NewConnection.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../authe/login.php");
    exit();
}

// Get lecturer ID
if (!isset($_GET['id'])) {
    header("Location: manage_lecturers.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch lecturer data
$result = $conn->query("SELECT * FROM users WHERE id='$id' AND role='lecturer'");
if ($result->num_rows != 1) {
    echo "Lecturer not found!";
    exit();
}

$lecturer = $result->fetch_assoc();
$error = "";
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];

    // Check if username exists (exclude current lecturer)
    $check = $conn->query("SELECT * FROM users WHERE username='$username' AND id!='$id'");
    if ($check->num_rows > 0) {
        $error = "Username already exists!";
    } else {
        $update = $conn->query("UPDATE users SET username='$username' WHERE id='$id'");
        if ($update) {
            $success = "Lecturer updated successfully!";
            $lecturer['username'] = $username;
        } else {
            $error = "Error updating lecturer: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Lecturer</title>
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
        <h2>Edit Lecturer</h2>
        <?php if($error) echo "<p class='message error'>$error</p>"; ?>
        <?php if($success) echo "<p class='message success'>$success</p>"; ?>

        <form method="POST" action="">
            <label>Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($lecturer['username']); ?>" required>

            <button type="submit">Update Lecturer</button>
        </form>

        <a class="back-link" href="manage_lecturers.php">⬅ Back to Lecturers List</a>
    </div>
</body>
</html>
