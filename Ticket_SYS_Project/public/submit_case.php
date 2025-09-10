<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id = $_SESSION['company_id'];
    $task_description = $_POST['task_description'];
    $date = $_POST['date'];
    $due = $_POST['due'];

    $stmt = $pdo->prepare("INSERT INTO job_case (company_id, task_description, date, due) VALUES (?, ?, ?, ?)");
    $stmt->execute([$company_id, $task_description, $date, $due]);

    header("Location: view_cases.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submit Job Case - Ticket System</title>
</head>
<body>
    <h2>Submit New Job Case</h2>
    <form method="POST">
        <textarea name="task_description" placeholder="Task Description" required></textarea><br>
        <input type="date" name="date" required><br>
        <input type="datetime-local" name="due" required><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>