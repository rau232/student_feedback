<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <div class="dashboard-container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h1>
        
        <div class="grid">
            <a href="submit_feedback.php" class="card">
                <h3>Submit New Feedback</h3>
                <p>Share your complaints, suggestions, or positive comments</p>
            </a>
            <a href="view_announcements.php" class="card">
                <h3>View Announcements</h3>
                <p>Check latest department updates</p>
            </a>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="../assets/script.js"></script>
</body>
</html>