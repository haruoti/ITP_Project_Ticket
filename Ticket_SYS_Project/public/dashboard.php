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
    <style>
        /* General body styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Center container */
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        /* Heading */
        h2 {
            color: #000000ff;
            margin-bottom: 20px;
        }

        /* Logout link */
        p a {
            color: #ff4d4d;
            text-decoration: none;
            font-weight: bold;
        }

        p a:hover {
            text-decoration: underline;
        }

        /* Menu container */
        .menu {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }

        /* Menu links */
        .menu a {
            display: inline-block;
            background: #ff8800ff;
            color: #fff;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            transition: background 0.3s ease;
            width: 200px;
            text-align: center;
        }

        .menu a:hover {
            background: #af5e02ff;
        }

        /* Responsive adjustments */
        @media (max-width: 600px) {
            .container {
                width: 90%;
                padding: 15px;
            }

            .menu a {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome to Ticket System</h2>
        <p><a href="logout.php">Logout</a></p>

        <?php if ($role === 'admin'): ?>
            <div class="menu">
                <a href="../admin/manage_companies.php">Manage Companies</a>
                <a href="view_cases.php">View All Job Cases</a>
            </div>
        <?php elseif ($role === 'company'): ?>
            <div class="menu">
                <a href="submit_case.php">Submit New Job Case</a>
                <a href="view_cases.php">My Job Cases</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
