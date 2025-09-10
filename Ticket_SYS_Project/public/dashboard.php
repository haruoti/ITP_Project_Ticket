<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Ticket System</title>
</head>
<body>
    <h2>Welcome to Ticket System</h2>
    <p><a href="logout.php">Logout</a></p>

    <?php if ($role === 'admin'): ?>
        <ul>
            <li><a href="../admin/manage_companies.php">Manage Companies</a></li>
            <li><a href="view_cases.php">View All Job Cases</a></li>
        </ul>
    <?php elseif ($role === 'company'): ?>
        <ul>
            <li><a href="submit_case.php">Submit New Job Case</a></li>
            <li><a href="view_cases.php">My Job Cases</a></li>
        </ul>
    <?php endif; ?>
</body>
</html>