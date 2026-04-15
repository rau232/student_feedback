<nav class="navbar">
    <div class="nav-container">
        <h2>CS Feedback System</h2>
        <div class="nav-links">
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="feedback.php">All Feedback</a>
                <a href="complaints.php">Complaints</a>
                <a href="suggestions.php">Suggestions</a>
                <a href="compliments.php">Positive Comments</a>
                <a href="reports.php">Reports</a>
                <a href="announcements.php">Announcements</a>
            <?php elseif ($_SESSION['role'] == 'student'): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="submit_feedback.php">Submit Feedback</a>
                <a href="view_announcements.php">Announcements</a>
            <?php elseif ($_SESSION['role'] == 'faculty'): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="announcements.php">Announcements</a>
            <?php endif; ?>
            
            <a href="../logout.html" style="color: #e74c3c;">Logout</a>
        </div>
    </div>
</nav>

<style>
.navbar {
    background: #2c3e50;
    color: white;
    padding: 15px 20px;
}
.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.nav-links a {
    color: white;
    margin: 0 12px;
    text-decoration: none;
}
.nav-links a:hover {
    color: #3498db;
}
</style>