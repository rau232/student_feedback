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
    <title>Announcements</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <div class="dashboard-container">
        <h1>Department Announcements</h1>
        
        <?php
        $stmt = $pdo->query("SELECT * FROM announcements WHERE status = 'approved' ORDER BY created_at DESC");
        $announcements = $stmt->fetchAll();
        
        if (count($announcements) > 0):
            foreach ($announcements as $ann):
        ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($ann['title']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($ann['content'])); ?></p>
                <small>Posted on: <?php echo $ann['created_at']; ?></small>
            </div>
        <?php
            endforeach;
        else:
            echo "<p>No announcements available at the moment.</p>";
        endif;
        ?>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>