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
    <title>Positive Comments</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <div class="dashboard-container">
        <h1>Positive Comments / Compliments</h1>

        <?php
        $stmt = $pdo->query("
            SELECT f.*, c.category 
            FROM feedback f 
            JOIN classification c ON f.feedback_id = c.feedback_id 
            WHERE c.category = 'compliment' 
            ORDER BY f.date_submitted DESC
        ");
        while ($row = $stmt->fetch()) {
            echo '<div class="card" style="border-left: 6px solid #27ae60;">';
            echo '<p><strong>Feedback:</strong> ' . nl2br(htmlspecialchars($row['message'])) . '</p>';
            echo '<small>Submitted: ' . $row['date_submitted'] . '</small>';
            echo '</div>';
        }
        ?>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>