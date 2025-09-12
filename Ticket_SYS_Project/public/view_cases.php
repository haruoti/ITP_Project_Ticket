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
    <link rel="stylesheet" href="background.css">
    <style>
        /* ===== General Body Styling ===== */
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background: rgba(255,255,255,0.97);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #000;
            margin-bottom: 20px;
        }

        /* ===== Table Styling ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th {
            background-color: #ff8800;
            color: white;
            text-align: left;
            padding: 14px 12px;
            font-weight: 600;
        }

        table td {
            padding: 14px 12px;
            text-align: left;
        }

        table, table th, table td {
            border: none;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f7ff;
            transition: background 0.3s ease;
        }

        /* ===== Buttons ===== */
        .edit-btn, .view-btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            font-size: 14px;
            transition: background 0.3s ease;
            cursor: pointer;
        }

        .edit-btn {
            background: #007bff;
            color: white;
        }
        .edit-btn:hover {
            background: #0056b3;
        }

        .view-btn {
            background: #28a745;
            color: white;
        }
        .view-btn:hover {
            background: #218838;
        }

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

        /* ===== Modal ===== */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 999;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #fff;
            border-radius: 8px;
            max-width: 500px;
            width: 90%;
            padding: 20px;
            position: relative;
        }

        .modal-content h3 {
            margin-top: 0;
        }

        .close-modal {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 20px;
            cursor: pointer;
            color: #555;
        }

        .modal-details p {
            margin: 8px 0;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <?php include 'logo.php'; ?>
    <div class="container">
        <h2>Job Cases</h2>

        <!-- Job Cases Table -->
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
                        <!-- <td><?= htmlspecialchars($case['due']); ?></td> -->
                        <td><?= htmlspecialchars($case['status']); ?></td>
                        <td><?= htmlspecialchars($case['assign_support']); ?></td>
                        <!-- <td><?= htmlspecialchars($case['contact_name'] ?? 'No contact person'); ?></td> -->
                        <td style="text-align:center;">
                            <button class="view-btn" onclick="viewCase(<?= $case['id']; ?>)">View</button>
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

    <!-- ===== Modal Popup ===== -->
    <div id="caseModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <h3>Job Case Details</h3>
            <div class="modal-details" id="modalDetails">
                Loading...
            </div>
        </div>
    </div>

    <script>
        function viewCase(caseId) {
            const modal = document.getElementById('caseModal');
            const detailsDiv = document.getElementById('modalDetails');

            modal.style.display = 'flex';
            detailsDiv.innerHTML = "Loading...";

            // AJAX Request
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "view_case_details.php?id=" + caseId, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    detailsDiv.innerHTML = xhr.responseText;
                } else {
                    detailsDiv.innerHTML = "Error loading case details.";
                }
            };
            xhr.send();
        }

        function closeModal() {
            document.getElementById('caseModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('caseModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
