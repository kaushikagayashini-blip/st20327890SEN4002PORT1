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

// Fetch lecturer to confirm deletion
$result = $conn->query("SELECT * FROM users WHERE id='$id' AND role='lecturer'");
if ($result->num_rows != 1) {
    echo "Lecturer not found!";
    exit();
}

$lecturer = $result->fetch_assoc();

// Handle deletion
if (isset($_POST['confirm'])) {
    $delete = $conn->query("DELETE FROM users WHERE id='$id' AND role='lecturer'");
    if ($delete) {
        header("Location: manage_lecturers.php?deleted=1");
        exit();
    } else {
        $error = "Error deleting lecturer: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Lecturer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8d7da;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .delete-container {
            background: #fff;
            padding: 30px 35px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            width: 400px;
            text-align: center;
        }

        h2 {
            color: #dc3545;
            margin-bottom: 20px;
        }

        p {
            margin-bottom: 25px;
            font-size: 16px;
        }

        button {
            padding: 10px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .confirm {
            background: #dc3545;
            color: #fff;
        }

        .confirm:hover {
            background: #a71d2a;
        }

        .cancel {
            background: #6c757d;
            color: #fff;
        }

        .cancel:hover {
            background: #495057;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }

        a {
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="delete-container">
        <h2>Delete Lecturer</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <p>Are you sure you want to delete <strong><?= htmlspecialchars($lecturer['username']); ?></strong>?</p>

        <form method="POST" action="">
            <button type="submit" name="confirm" class="confirm">Yes, Delete</button>
            <a href="manage_lecturers.php" class="cancel">Cancel</a>
        </form>
    </div>
</body>
</html>
