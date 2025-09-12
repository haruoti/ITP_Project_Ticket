<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = $_POST['company_name'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO company (company_name, address) VALUES (?, ?)");
        $stmt->execute([$company_name, $address]);
        $company_id = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO users (username, password, role, company_id) VALUES (?, ?, 'company', ?)");
        $stmt->execute([$username, $password, $company_id]);

        $pdo->commit();
        $message = "Company and user account created successfully.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Company - Ticket System</title>
    <link rel="preload" href="../picture/background.jpg" as="image">
    <link rel="stylesheet" href="../public/background.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            padding: 20px;
            background: rgba(255,255,255,0.95);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #000;
            margin-bottom: 20px;
        }

        p.message {
            text-align: center;
            font-weight: bold;
            color: #ff8800;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        input[type="text"], input[type="password"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        textarea { min-height: 80px; }

        button {
            background: #00aa00ff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
            margin-top: 10px;
        }

        button:hover {
            background: #01ec01ff;
        }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            background: #ccc;
            color: #000;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
        }

        .back-link:hover {
            background: #999;
        }
    </style>
</head>
<body>
    <?php include '../public/logo.php'; ?>
    <div class="container">
        <h2>Create New Company</h2>
        <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

        <form method="POST">
            <div class="form-group">
                <label>Company Name</label>
                <input type="text" name="company_name" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" required></textarea>
            </div>

            <div class="form-group">
                <label>Username for Company Account</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" name="create_company">Create Company</button>
            <a href="manage_companies.php" class="back-link">Cancel</a>
        </form>
    </div>
</body>
</html>
