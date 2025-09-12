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
        $status = $_POST['status'];
        $assign_support = $_POST['assign_support'];

        $stmt = $pdo->prepare("UPDATE job_case 
                                SET task_description = ?, date = ?, due = ?, status = ?, assign_support = ? 
                                WHERE id = ?");
        $stmt->execute([$task_description, $date, $due, $status, $assign_support, $case_id]);
    } else {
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
    $stmt = $pdo->query("SELECT job_case.*, company.company_name, contact_person.contact_name 
                         FROM job_case 
                         JOIN company ON job_case.company_id = company.id
                         LEFT JOIN contact_person ON job_case.contact_person_id = contact_person.id
                         ORDER BY job_case.created_at DESC");
} else {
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
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #333;
            margin: 0;
            padding: 0;
            background: url('../picture/background.jpg') no-repeat center center / cover;
            background-attachment: fixed;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #000;
            margin-bottom: 20px;
        }

        .message {
            text-align: center;
            font-weight: bold;
            color: green;
            margin-bottom: 15px;
        }

        /* Clean table styling */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
        }

        table th, table td {
            padding: 12px;
            text-align: left;
        }

        table th {
            background-color: #ff8800;
            color: #fff;
            font-weight: bold;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        /* Buttons */
        .action-btn {
            background: #007bff;
            color: white;
            padding: 6px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            margin-right: 5px;
        }

        .action-btn:hover {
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

        /* Modal styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 500px;
            max-width: 90%;
            position: relative;
        }

        .modal-close {
            position: absolute;
            top: 8px;
            right: 12px;
            background: #ccc;
            border: none;
            border-radius: 50%;
            padding: 5px 10px;
            cursor: pointer;
        }

        .modal-close:hover {
            background: #999;
        }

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

        <table>
            <tr>
                <?php if ($role === 'admin'): ?>
                    <th>Company</th>
                <?php endif; ?>
                <th>Description</th>
                <th>Date Added</th>
                <!-- <th>Available Date</th> -->
                <th>Status</th>
                <th>Assigned Support</th>
                <!-- <th>Contact Person</th> -->
                <th>Action</th>
            </tr>
            <?php foreach ($cases as $case): ?>
                <tr>
                    <?php if ($role === 'admin'): ?>
                        <td><?= htmlspecialchars($case['company_name']); ?></td>
                    <?php endif; ?>
                    <td><?= htmlspecialchars($case['task_description']); ?></td>
                    <td><?= htmlspecialchars($case['date']); ?></td>
                    <!-- <td><?= htmlspecialchars($case['due']); ?></td> -->
                    <td><?= htmlspecialchars($case['status']); ?></td>
                    <td><?= htmlspecialchars($case['assign_support']); ?></td>
                    <!-- <td><?= htmlspecialchars($case['contact_name'] ?? 'No contact person'); ?></td> -->
                    <td>
                        <button class="action-btn" onclick="viewCase(<?= $case['id']; ?>)">View</button>
                        <a href="?edit_id=<?= $case['id']; ?>" class="action-btn">Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div style="text-align:center;">
            <a href="dashboard.php" class="back-link">Back to Dashboard</a>
        </div>
    </div>

    <!-- Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()">X</button>
            <div id="modalDetails">Loading...</div>
        </div>
    </div>

    <script>
        function viewCase(caseId) {
            document.getElementById('viewModal').style.display = 'flex';
            document.getElementById('modalDetails').innerHTML = 'Loading...';

            // AJAX request
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'view_case_details.php?id=' + caseId, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    document.getElementById('modalDetails').innerHTML = xhr.responseText;
                } else {
                    document.getElementById('modalDetails').innerHTML = 'Error loading case details.';
                }
            };
            xhr.send();
        }

        function closeModal() {
            document.getElementById('viewModal').style.display = 'none';
        }
    </script>
</body>
</html>
