<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

// Fetch all companies
$companies = $pdo->query("SELECT company.*, users.username 
                          FROM company 
                          LEFT JOIN users ON company.id = users.company_id 
                          WHERE users.role = 'company'
                          ORDER BY company.company_name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Companies - Ticket System</title>
    <link rel="preload" href="../picture/background.jpg" as="image">
    <link rel="stylesheet" href="../public/background.css">
    <style>
        /* ===== General Page Styling ===== */
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: rgba(255,255,255,0.95);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2, h3 {
            text-align: center;
            color: #000;
            margin-bottom: 20px;
        }

        /* ===== Top Actions ===== */
        .top-actions {
            text-align: right;
            margin-bottom: 20px;
        }

        .create-btn {
            background: #00aa00;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .create-btn:hover {
            background: #01ec01;
        }

        /* ===== Rounded Table Styling ===== */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 15px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        /* Table Header */
        table th {
            background-color: #ff8800;
            color: white;
            text-align: left;
            font-weight: 600;
            padding: 14px 12px;
        }

        /* Table Body */
        table td {
            padding: 14px 12px;
            text-align: left;
        }

        /* Remove visible borders */
        table, table th, table td {
            border: none;
        }

        /* Zebra striping */
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Row hover effect */
        table tr:hover {
            background-color: #f1f7ff;
            transition: background 0.3s ease;
        }

        /* ===== Buttons ===== */
        .edit-btn {
            background: #007bff;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s ease;
            font-size: 14px;
        }

        .edit-btn:hover {
            background: #0056b3;
        }

        /* Back button styling */
        .back-link {
            display: inline-block;
            margin-top: 20px;
            background: #ccc;
            color: #000;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .back-link:hover {
            background: #999;
        }
    </style>
</head>
<body>
    <?php include '../public/logo.php'; ?>
    <div class="container">
        <h2>Manage Companies</h2>

        <h3>Existing Companies</h3>
        <div class="top-actions">
            <a href="create_company.php" class="create-btn">+ Create</a>
        </div>

        <!-- Rounded Table -->
        <table>
            <tr>
                <th>Company Name</th>
                <th>Address</th>
                <th>Username</th>
                <th style="text-align: center;">Action</th>
            </tr>
            <?php if (!empty($companies)): ?>
                <?php foreach ($companies as $company): ?>
                    <tr>
                        <td><?= htmlspecialchars($company['company_name']); ?></td>
                        <td><?= htmlspecialchars($company['address']); ?></td>
                        <td><?= htmlspecialchars($company['username']); ?></td>
                        <td style="text-align: center;">
                            <a href="edit_company.php?id=<?= $company['id']; ?>" class="edit-btn">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center; color:#777; padding:20px;">
                        No companies found.
                    </td>
                </tr>
            <?php endif; ?>
        </table>

        <div style="text-align:center;">
            <a href="../public/dashboard.php" class="back-link">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>