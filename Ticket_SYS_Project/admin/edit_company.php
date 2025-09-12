<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_companies.php");
    exit();
}

$company_id = $_GET['id'];
$message = "";

// Fetch company data
$stmt = $pdo->prepare("SELECT company.*, users.username FROM company 
                        LEFT JOIN users ON company.id = users.company_id 
                        WHERE company.id = ?");
$stmt->execute([$company_id]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$company) {
    header("Location: manage_companies.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = $_POST['company_name'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("UPDATE company SET company_name = ?, address = ? WHERE id = ?");
        $stmt->execute([$company_name, $address, $company_id]);

        if ($password) {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, password = ? WHERE company_id = ?");
            $stmt->execute([$username, $password, $company_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE company_id = ?");
            $stmt->execute([$username, $company_id]);
        }

        $pdo->commit();
        $message = "Company and user account updated successfully.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Company - Ticket System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('../picture/background.jpg') no-repeat center center fixed;
            background-size: cover;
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
        }

        .back-link:hover {
            background: #999;
        }
    </style>
</head>
<body>
    <?php include '../public/logo.php'; ?>
    <div class="container">
        <h2>Edit Company</h2>
        <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

        <form method="POST">
            <div class="form-group">
                <label>Company Name</label>
                <input type="text" name="company_name" value="<?= htmlspecialchars($company['company_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" required><?= htmlspecialchars($company['address']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Username for Company Account</label>
                <input type="text" name="username" value="<?= htmlspecialchars($company['username']); ?>" required>
            </div>

            <div class="form-group">
                <label>Password (Leave blank to keep current)</label>
                <input type="password" name="password">
            </div>

            <button type="submit">Update Company</button>
            <a href="manage_companies.php" class="back-link">Cancel</a>
        </form>
    </div>
</body>
</html>
