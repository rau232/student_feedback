<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CS Feedback System</title>
    <link rel="stylesheet" href="..assets/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <div class="dashboard-container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> (Administrator)</h1>
        <p>Department of Computer Science - NEMSU Tagbina Campus</p>

        <div class="grid">
            <?php
            // Count statistics
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM feedback");
            $total = $stmt->fetch()['total'];

            $stmt = $pdo->query("SELECT COUNT(*) as complaints FROM classification WHERE category = 'complaint'");
            $complaints = $stmt->fetch()['complaints'];

            $stmt = $pdo->query("SELECT COUNT(*) as suggestions FROM classification WHERE category = 'suggestion'");
            $suggestions = $stmt->fetch()['suggestions'];

            $stmt = $pdo->query("SELECT COUNT(*) as compliments FROM classification WHERE category = 'compliment'");
            $compliments = $stmt->fetch()['compliments'];
            ?>

            <div class="card">
                <h3>Total Feedback</h3>
                <h2><?php echo $total; ?></h2>
            </div>
            <div class="card" style="border-left: 5px solid #e74c3c;">
                <h3>Complaints</h3>
                <h2 style="color:#e74c3c;"><?php echo $complaints; ?></h2>
            </div>
            <div class="card" style="border-left: 5px solid #f39c12;">
                <h3>Suggestions</h3>
                <h2 style="color:#f39c12;"><?php echo $suggestions; ?></h2>
            </div>
            <div class="card" style="border-left: 5px solid #27ae60;">
                <h3>Positive Comments</h3>
                <h2 style="color:#27ae60;"><?php echo $compliments; ?></h2>
            </div>
        </div>

        <h2 style="margin-top: 40px;">Quick Actions</h2>
        <div class="grid">
            <a href="complaints.php" class="card">View Confidential Complaints</a>
            <a href="suggestions.php" class="card">View Suggestions</a>
            <a href="compliments.php" class="card">View Positive Comments</a>
            <a href="reports.php" class="card">Generate Reports</a>
            <a href="announcements.php" class="card">Manage Announcements</a>
            <a href="feedback.php" class="card">All Feedback Management</a>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="../assets/script.js"></script>
</body>
</html>