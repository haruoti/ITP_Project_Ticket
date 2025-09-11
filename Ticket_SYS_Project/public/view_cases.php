<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$message = "";
$edit_mode = false;
$edit_case = null;

// Handle Update Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_case'])) {
    $case_id = $_POST['case_id'];
    $task_description = $_POST['task_description'];
    $date = $_POST['date'];
    $due = $_POST['due'];
    $status = $_POST['status'];
    $assign_support = $_POST['assign_support'];

    $stmt = $pdo->prepare("UPDATE job_case 
                            SET task_description = ?, date = ?, due = ?, status = ?, assign_support = ? 
                            WHERE id = ?");
    $stmt->execute([$task_description, $date, $due, $status, $assign_support, $case_id]);
    $message = "Job case updated successfully!";
}

// Load Edit Case Info
if ($role === 'admin' && isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM job_case WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_case = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($edit_case) {
        $edit_mode = true;
    }
}

// Fetch all job cases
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
    <style>
        /* General body styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Main container */
        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Heading */
        h2 {
            text-align: center;
            color: #000;
            margin-bottom: 20px;
        }

        /* Message styling */
        .message {
            text-align: center;
            font-weight: bold;
            color: green;
            margin-bottom: 15px;
        }

        /* Table styling */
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
            color: #fff;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Buttons */
        .edit-btn {
            background: #007bff;
            color: white;
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .edit-btn:hover {
            background: #0056b3;
        }

        .cancel-btn {
            background: #ccc;
            color: #000;
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
        }

        /* Back button */
        .back-link {
            display: inline-block;
            margin-top: 20px;
            background: #ccc;
            color: #000;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
        }

        .back-link:hover {
            background: #999;
        }

        /* Edit form */
        .edit-form {
            margin-bottom: 20px;
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .edit-form input, 
        .edit-form textarea {
            width: 95%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .edit-form button {
            margin-top: 10px;
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .edit-form .save-btn {
            background: #28a745;
            color: white;
        }

        .edit-form .save-btn:hover {
            background: #218838;
        }

        .edit-form .cancel-btn {
            margin-left: 10px;
            background: #ccc;
        }

        /* Responsive design */
        @media (max-width: 600px) {
            .container {
                width: 90%;
                padding: 15px;
            }

            table th, table td {
                font-size: 14px;
                padding: 8px;
            }

            .back-link {
                display: block;
                text-align: center;
                margin: 15px auto 0 auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Job Cases</h2>
        <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

        <!-- Edit Form (Admin Only) -->
        <?php if ($edit_mode && $role === 'admin'): ?>
            <div class="edit-form">
                <h3>Edit Job Case</h3>
                <form method="POST">
                    <input type="hidden" name="case_id" value="<?= htmlspecialchars($edit_case['id']); ?>">

                    <label>Task Description:</label><br>
                    <textarea name="task_description" required><?= htmlspecialchars($edit_case['task_description']); ?></textarea><br>

                    <label>Date:</label><br>
                    <input type="date" name="date" value="<?= htmlspecialchars($edit_case['date']); ?>" required><br>

                    <label>Due Date:</label><br>
                    <input type="datetime-local" name="due" value="<?= htmlspecialchars($edit_case['due']); ?>" required><br>

                    <label>Status:</label><br>
                    <input type="text" name="status" value="<?= htmlspecialchars($edit_case['status']); ?>" required><br>

                    <label>Assigned Support:</label><br>
                    <input type="text" name="assign_support" value="<?= htmlspecialchars($edit_case['assign_support']); ?>"><br>

                    <button type="submit" name="update_case" class="save-btn">Save Changes</button>
                    <a href="view_cases.php" class="cancel-btn">Cancel</a>
                </form>
            </div>
        <?php endif; ?>

        <!-- Job Cases Table -->
        <table>
            <tr>
                <?php if ($role === 'admin'): ?>
                    <th>Company</th>
                <?php endif; ?>
                <th>Description</th>
                <th>Date</th>
                <th>Due</th>
                <th>Status</th>
                <th>Assigned Support</th>
                <?php if ($role === 'admin'): ?>
                    <th>Action</th>
                <?php endif; ?>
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

                    <?php if ($role === 'admin'): ?>
                        <td>
                            <a href="?edit_id=<?= $case['id']; ?>" class="edit-btn">Edit</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </table>

        <div style="text-align:center;">
            <a href="dashboard.php" class="back-link">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
