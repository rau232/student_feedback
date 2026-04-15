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
    <title>Submit Feedback</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <div class="dashboard-container">
        <h1>Submit Feedback</h1>
        
        <form action="submit_process.php" method="POST">
            <textarea name="message" rows="10" placeholder="Write your honest feedback here..." required></textarea>
            <button type="submit">Submit Feedback</button>
        </form>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="../assets/script.js"></script>
</body>
</html>