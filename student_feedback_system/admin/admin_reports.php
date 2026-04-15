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
    <title>Reports & Statistics</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <div class="dashboard-container">
        <h1>Feedback Reports & Trends</h1>

        <canvas id="feedbackChart" width="800" height="400"></canvas>
    </div>

    <script>
        const ctx = document.getElementById('feedbackChart');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Complaints', 'Suggestions', 'Positive Comments'],
                datasets: [{
                    data: [45, 52, 31],  // Replace with real counts from PHP if needed
                    backgroundColor: ['#e74c3c', '#f39c12', '#27ae60']
                }]
            },
            options: { responsive: true }
        });
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>