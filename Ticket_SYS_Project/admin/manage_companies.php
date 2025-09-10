<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = $_POST['company_name'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $pdo->beginTransaction();

        // Insert into company table
        $stmt = $pdo->prepare("INSERT INTO company (company_name, address) VALUES (?, ?)");
        $stmt->execute([$company_name, $address]);
        $company_id = $pdo->lastInsertId();

        // Insert into users table
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role, company_id) VALUES (?, ?, 'company', ?)");
        $stmt->execute([$username, $password, $company_id]);

        $pdo->commit();
        $message = "Company and user account created successfully.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "Error: " . $e->getMessage();
    }
}

$companies = $pdo->query("SELECT company.*, users.username FROM company 
                          LEFT JOIN users ON company.id = users.company_id 
                          WHERE users.role = 'company'
                          ORDER BY company.company_name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Companies - Ticket System</title>
</head>
<body>
    <h2>Manage Companies</h2>
    <?php if (!empty($message)) echo "<p>$message</p>"; ?>
    <form method="POST">
        <h3>Create New Company</h3>
        <input type="text" name="company_name" placeholder="Company Name" required><br>
        <textarea name="address" placeholder="Address" required></textarea><br>
        <input type="text" name="username" placeholder="Username for Company Account" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Create Company</button>
    </form>

    <h3>Existing Companies</h3>
    <table border="1">
        <tr>
            <th>Company Name</th>
            <th>Address</th>
            <th>Username</th>
        </tr>
        <?php foreach ($companies as $company): ?>
            <tr>
                <td><?= htmlspecialchars($company['company_name']); ?></td>
                <td><?= htmlspecialchars($company['address']); ?></td>
                <td><?= htmlspecialchars($company['username']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>