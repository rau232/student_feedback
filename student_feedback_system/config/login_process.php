<?php
session_start();
include 'db.php'; // your database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Select table based on role
    if ($role == "admin") {
        $table = "admins";
    } elseif ($role == "faculty") {
        $table = "faculty";
    } else {
        $table = "students";
    }

    $query = "SELECT * FROM $table WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {

        // Verify password
        if (password_verify($password, $user['password'])) {

            // STORE SESSION
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $role;

            // ✅ REDIRECT BASED ON ROLE
            if ($role == "admin") {
                header("Location: ../admin/admin.php");
            } elseif ($role == "faculty") {
                header("Location: ../faculty/faculty.php");
            } else {
                header("Location: ../student/student.php");
            }

            exit();

        } else {
            echo "Invalid password!";
        }

    } else {
        echo "User not found!";
    }
}
?>