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

/* -------------------------
   HANDLE UPDATE REQUEST
-------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_case'])) {
    $case_id = $_POST['case_id'];
    $task_description = $_POST['task_description'];
    $date = $_POST['date'];
    $due = $_POST['due'];

    if ($role === 'admin') {
        // Admin can update everything
        $status = $_POST['status'];
        $assign_support = $_POST['assign_support'];

        $stmt = $pdo->prepare("UPDATE job_case 
                                SET task_description = ?, date = ?, due = ?, status = ?, assign_support = ? 
                                WHERE id = ?");
        $stmt->execute([$task_description, $date, $due, $status, $assign_support, $case_id]);
    } else {
        // Company user cannot update status or assign_support
        $stmt = $pdo->prepare("UPDATE job_case 
                                SET task_description = ?, date = ?, due = ? 
                                WHERE id = ? AND company_id = ?");
        $stmt->execute([$task_description, $date, $due, $case_id, $_SESSION['company_id']]);
    }

    $message = "Job case updated successfully!";
}

/* -------------------------
   LOAD EDIT CASE INFO
-------------------------- */
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];

    if ($role === 'admin') {
        $stmt = $pdo->prepare("SELECT job_case.*, company.company_name, contact_person.contact_name 
                                FROM job_case 
                                JOIN company ON job_case.company_id = company.id
                                LEFT JOIN contact_person ON job_case.contact_person_id = contact_person.id
                                WHERE job_case.id = ?");
        $stmt->execute([$edit_id]);
    } else {
        // Company user can only edit their own cases
        $stmt = $pdo->prepare("SELECT job_case.*, contact_person.contact_name 
                                FROM job_case 
                                LEFT JOIN contact_person ON job_case.contact_person_id = contact_person.id
                                WHERE job_case.id = ? AND job_case.company_id = ?");
        $stmt->execute([$edit_id, $_SESSION['company_id']]);
    }

    $edit_case = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($edit_case) {
        $edit_mode = true;
    }
}

/* -------------------------
   FETCH ALL JOB CASES
-------------------------- */
if ($role === 'admin') {
    // Admin sees all cases
    $stmt = $pdo->query("SELECT job_case.*, company.company_name, contact_person.contact_name 
                         FROM job_case 
                         JOIN company ON job_case.company_id = company.id
                         LEFT JOIN contact_person ON job_case.contact_person_id = contact_person.id
                         ORDER BY job_case.created_at DESC");
} else {
    // Company only sees their own cases
    $company_id = $_SESSION['company_id'];
    $stmt = $pdo->prepare("SELECT job_case.*, contact_person.contact_name 
                            FROM job_case 
                            LEFT JOIN contact_person ON job_case.contact_person_id = contact_person.id
                            WHERE job_case.company_id = ? 
                            ORDER BY job_case.created_at DESC");
    $stmt->execute([$company_id]);
}

$cases = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Job Cases - Ticket System</title>
    <style>
        /* ===== General Body Styling ===== */
        body {
            font-family: Arial, sans-serif;
            background: url('../picture/background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* ===== Main Container ===== */
        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background: rgba(255,255,255,0.97);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* ===== Headings ===== */
        h2 {
            text-align: center;
            color: #000;
            margin-bottom: 20px;
        }

        /* ===== Messages ===== */
        .message {
            text-align: center;
            font-weight: bold;
            color: green;
            margin-bottom: 15px;
        }

        /* ===== Clean Table Styling ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        /* Table Header */
        table th {
            background-color: #ff8800;
            color: white;
            text-align: left;
            padding: 14px 12px;
            font-weight: 600;
        }

        /* Table Body Cells */
        table td {
            padding: 14px 12px;
            text-align: left;
        }

        /* Remove hard borders */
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
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .edit-btn:hover {
            background: #0056b3;
        }

        .cancel-btn {
            background: #ccc;
            color: #000;
            padding: 6px 10px;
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
            transition: background 0.3s ease;
        }

        .back-link:hover {
            background: #999;
        }

        /* ===== Edit Form ===== */
        .edit-form {
            margin-bottom: 20px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
        }

        .edit-form input,
        .edit-form textarea,
        .edit-form select {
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
            transition: background 0.3s ease;
        }

        .edit-form .save-btn:hover {
            background: #218838;
        }

        .edit-form .cancel-btn {
            margin-left: 10px;
            background: #ccc;
        }

        /* ===== Responsive Design ===== */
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
    <?php include 'logo.php'; ?>
    <div class="container">
        <h2>Job Cases</h2>
        <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

        <!-- Edit Form -->
        <?php if ($edit_mode): ?>
            <div class="edit-form">
                <h3>Edit Job Case</h3>
                <form method="POST">
                    <input type="hidden" name="case_id" value="<?= htmlspecialchars($edit_case['id']); ?>">

                    <label>Task Description:</label><br>
                    <textarea name="task_description" required><?= htmlspecialchars($edit_case['task_description']); ?></textarea><br>

                    <label>Date:</label><br>
                    <input type="date" name="date" value="<?= htmlspecialchars($edit_case['date']); ?>" required><br>

                    <label>Available Date:</label><br>
                    <input type="datetime-local" name="due" value="<?= htmlspecialchars($edit_case['due']); ?>" required><br>

                    <?php if ($role === 'admin'): ?>
                        <label>Status:</label><br>
                        <select name="status" required>
                            <option value="Pending" <?= $edit_case['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Completed" <?= $edit_case['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                        </select><br>

                        <label>Assigned Support:</label><br>
                        <input type="text" name="assign_support" value="<?= htmlspecialchars($edit_case['assign_support']); ?>"><br>
                    <?php endif; ?>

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
                <th>Date Added</th>
                <th>Available Date</th>
                <th>Status</th>
                <th>Assigned Support</th>
                <th>Contact Person</th>
                <th style="text-align:center;">Action</th>
            </tr>
            <?php if (!empty($cases)): ?>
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
                        <td><?= htmlspecialchars($case['contact_name'] ?? 'No contact person'); ?></td>
                        <td style="text-align:center;">
                            <a href="?edit_id=<?= $case['id']; ?>" class="edit-btn">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= $role === 'admin' ? '8' : '7'; ?>" style="text-align:center; padding:20px; color:#777;">
                        No job cases found.
                    </td>
                </tr>
            <?php endif; ?>
        </table>

        <div style="text-align:center;">
            <a href="dashboard.php" class="back-link">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
