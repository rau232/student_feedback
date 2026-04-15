<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out...</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="logout-container">
        <h2>You have been logged out successfully.</h2>
        <p>Redirecting to login page...</p>
        <a href="../login.php   " class="btn">Go to Login</a>
    </div>

    <script>
        // Auto redirect after 2 seconds
        setTimeout(() => {
            window.location.href = "../login.php";
        }, 2000);
    </script>
</body>
</html>