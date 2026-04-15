<?php
session_start();
include '../config/db.php';
include '../classification/classify.php';   // <-- Your classification file

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
    
    $student_id = $_SESSION['user_id'];
    $message = trim($_POST['message']);

    if (empty($message)) {
        echo "<script>alert('Feedback message cannot be empty!'); window.location='submit_feedback.php';</script>";
        exit();
    }

    // 1. Insert the raw feedback
    $stmt = $pdo->prepare("INSERT INTO feedback (student_id, message) VALUES (?, ?)");
    $stmt->execute([$student_id, $message]);
    $feedback_id = $pdo->lastInsertId();

    // 2. Classify the feedback (using rule-based or Gemini)
    $classification = classify_feedback($message);

    // 3. Save the classification result
    $stmt2 = $pdo->prepare("INSERT INTO classification (feedback_id, category) VALUES (?, ?)");
    $stmt2->execute([$feedback_id, $classification['category']]);

    // Optional: You can also store confidence and reason if you add extra columns later
    // For now we only store category as per your ERD

    echo "<script>
        alert('Thank you! Your feedback has been submitted successfully.\\n\\nCategory: " . 
             strtoupper($classification['category']) . 
             "\\nReason: " . htmlspecialchars($classification['reason']) . "');
        window.location = 'dashboard.php';
    </script>";

    exit();
} else {
    header("Location: ../login.php");
    exit();
}
?>