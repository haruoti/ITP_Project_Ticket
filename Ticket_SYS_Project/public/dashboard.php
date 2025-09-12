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
    <link rel="preload" href="../picture/background.jpg" as="image">
    <link rel="stylesheet" href="background.css">
    <style>
        /* ======= GLOBAL BACKGROUND ======= */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* ======= GLASS CONTAINER ======= */
        .container {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
            width: 350px;
            z-index: 5;
        }

        /* ======= HEADINGS ======= */
        h2 {
            color: #ffffff;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 0 0 8px rgba(0,0,0,0.5);
        }

        /* ======= LOGOUT LINK ======= */
        p a {
            color: #ff4d4d;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        p a:hover {
            color: #ff0000;
        }

        /* ======= MENU STYLING ======= */
        .menu {
            margin-top: 25px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }

        .menu a {
            display: inline-block;
            background: linear-gradient(135deg, #ff8800, #e07000);
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            width: 220px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .menu a:hover {
            background: linear-gradient(135deg, #e07000, #c85c00);
            transform: scale(1.05);
        }

        /* ======= RESPONSIVE ======= */
        @media (max-width: 600px) {
            .container {
                width: 90%;
                padding: 20px;
            }

            .menu a {
                width: 100%;
            }
        }

        /* ======= ADMIN SPECIFIC COLOR SCHEME ======= */
        <?php if ($role === 'admin'): ?>
        .menu a {
            background: linear-gradient(135deg, #444, #222);
        }
        .menu a:hover {
            background: linear-gradient(135deg, #333, #111);
        }
        <?php endif; ?>
    </style>
</head>
<body>
    <?php include 'logo.php'; ?>
    <div class="container">
        <h2>Welcome to Ticket System</h2>
        <p><a href="logout.php">Logout</a></p>

        <?php if ($role === 'admin'): ?>
            <div class="menu">
                <a href="submit_case.php">Submit New Job Case</a>
                <a href="../admin/manage_companies.php">Manage Companies</a>
                <a href="view_cases.php">View All Job Cases</a>
            </div>
        <?php elseif ($role === 'company'): ?>
            <div class="menu">
                <a href="submit_case.php">Submit New Job Case</a>
                <a href="view_cases.php">My Job Cases</a>
                <a href="Add_Contact.php">Add Contact Person</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
