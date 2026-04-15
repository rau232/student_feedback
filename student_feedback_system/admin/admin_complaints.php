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
    <title>Confidential Complaints</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <div class="dashboard-container">
        <h1>Confidential Complaints</h1>
        <p style="color: #e74c3c; font-weight: bold;">These are kept private and visible only to administrators.</p>

        <?php
        $stmt = $pdo->query("
            SELECT f.feedback_id, f.message, f.date_submitted, c.category 
            FROM feedback f 
            JOIN classification c ON f.feedback_id = c.feedback_id 
            WHERE c.category = 'complaint' 
            ORDER BY f.date_submitted DESC
        ");
        $complaints = $stmt->fetchAll();
        ?>

        <?php if (count($complaints) > 0): ?>
            <?php foreach ($complaints as $comp): ?>
                <div class="card" style="border-left: 6px solid #e74c3c; margin-bottom: 15px;">
                    <p><strong>Feedback:</strong> <?php echo nl2br(htmlspecialchars($comp['message'])); ?></p>
                    <small>Submitted: <?php echo $comp['date_submitted']; ?></small>
                    <br><br>
                    <a href="respond.php?feedback_id=<?php echo $comp['feedback_id']; ?>" class="btn">Respond Privately</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No complaints received yet.</p>
        <?php endif; ?>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>