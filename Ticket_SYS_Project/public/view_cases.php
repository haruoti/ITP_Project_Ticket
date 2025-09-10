<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];

if ($role === 'admin') {
    $stmt = $pdo->query("SELECT job_case.*, company.company_name 
                         FROM job_case 
                         JOIN company ON job_case.company_id = company.id
                         ORDER BY job_case.created_at DESC");
} else {
    $company_id = $_SESSION['company_id'];
    $stmt = $pdo->prepare("SELECT * FROM job_case WHERE company_id = ? ORDER BY created_at DESC");
    $stmt->execute([$company_id]);
}

$cases = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Job Cases - Ticket System</title>
</head>
<body>
    <h2>Job Cases</h2>
    <table border="1">
        <tr>
            <?php if ($role === 'admin'): ?>
                <th>Company</th>
            <?php endif; ?>
            <th>Description</th>
            <th>Date</th>
            <th>Due</th>
            <th>Status</th>
            <th>Assigned Support</th>
        </tr>
        <?php foreach ($cases as $case): ?>
            <tr>
                <?php if ($role === 'admin'): ?>
                    <td><?= htmlspecialchars($case['company_name']); ?></td>
                <?php endif; ?>
                <td><?= htmlspecialchars($case['task_description']); ?></td>
                <td><?= htmlspecialchars($case['date']); ?></td>
                <td><?= htmlspecialchars($case['due']); ?></td>
                <td><?= htmlspecialchars($case['status']); ?></td>
                <td><?= htmlspecialchars($case['assign_support']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>