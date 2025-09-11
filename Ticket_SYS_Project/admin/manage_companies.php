<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

$message = "";
$edit_mode = false;
$edit_company = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_company'])) {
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

    } elseif (isset($_POST['update_company'])) {
        $company_id = $_POST['company_id'];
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
}

if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT company.*, users.username FROM company 
                            LEFT JOIN users ON company.id = users.company_id 
                            WHERE company.id = ?");
    $stmt->execute([$edit_id]);
    $edit_company = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($edit_company) {
        $edit_mode = true;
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

        h2, h3 {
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
            margin-bottom: 30px;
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

        .cancel-btn {
            display: inline-block;
            background: #ccc;
            text-align: center;
            color: #000;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 10px;
            transition: background 0.3s ease;
        }

        .cancel-btn:hover {
            background: #999;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background-color: #ff8800;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .edit-btn {
            background: #007bff;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .edit-btn:hover {
            background: #0056b3;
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
        <h2>Manage Companies</h2>
        <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

        <form method="POST">
            <h3><?= $edit_mode ? "Edit Company" : "Create New Company"; ?></h3>
            <input type="hidden" name="company_id" value="<?= $edit_mode ? htmlspecialchars($edit_company['id']) : ''; ?>">

            <div class="form-group">
                <label>Company Name</label>
                <input type="text" name="company_name" value="<?= $edit_mode ? htmlspecialchars($edit_company['company_name']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" required><?= $edit_mode ? htmlspecialchars($edit_company['address']) : ''; ?></textarea>
            </div>

            <div class="form-group">
                <label>Username for Company Account</label>
                <input type="text" name="username" value="<?= $edit_mode ? htmlspecialchars($edit_company['username']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label>Password (Leave blank to keep current)</label>
                <input type="password" name="password">
            </div>

            <?php if ($edit_mode): ?>
                <button type="submit" name="update_company">Update Company</button>
                <a href="manage_companies.php" class="cancel-btn">Cancel</a>
            <?php else: ?>
                <button type="submit" name="create_company">Create Company</button>
            <?php endif; ?>
        </form>

        <h3>Existing Companies</h3>
        <table>
            <tr>
                <th>Company Name</th>
                <th>Address</th>
                <th>Username</th>
                <th>Action</th>
            </tr>
            <?php foreach ($companies as $company): ?>
                <tr>
                    <td><?= htmlspecialchars($company['company_name']); ?></td>
                    <td><?= htmlspecialchars($company['address']); ?></td>
                    <td><?= htmlspecialchars($company['username']); ?></td>
                    <td>
                        <a href="?edit_id=<?= $company['id']; ?>" class="edit-btn">Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div style="text-align:center;">
            <a href="../public/dashboard.php" class="back-link">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
