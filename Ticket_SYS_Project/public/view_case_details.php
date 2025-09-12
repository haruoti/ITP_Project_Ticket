<?php
require_once "../config/db.php";
session_start();

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    exit("Invalid access.");
}

$case_id = intval($_GET['id']);
$role = $_SESSION['role'];

/* -----------------------------
   FETCH CASE WITH CONTACT INFO
------------------------------ */
if ($role === 'admin') {
    $stmt = $pdo->prepare("SELECT job_case.*, 
                                   company.company_name, 
                                   contact_person.contact_name, 
                                   contact_person.phone_no, 
                                   contact_person.position
                            FROM job_case 
                            JOIN company ON job_case.company_id = company.id
                            LEFT JOIN contact_person ON job_case.contact_person_id = contact_person.id
                            WHERE job_case.id = ?");
    $stmt->execute([$case_id]);
} else {
    $stmt = $pdo->prepare("SELECT job_case.*, 
                                   contact_person.contact_name, 
                                   contact_person.phone_no, 
                                   contact_person.position
                            FROM job_case 
                            LEFT JOIN contact_person ON job_case.contact_person_id = contact_person.id
                            WHERE job_case.id = ? AND job_case.company_id = ?");
    $stmt->execute([$case_id, $_SESSION['company_id']]);
}

$case = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$case) {
    echo "<p>Case not found or you don't have access.</p>";
    exit;
}
?>

<div style="padding: 10px; font-family: Arial, sans-serif;">
    <h3 style="margin-top: 0;">Case Details</h3>

    <?php if ($role === 'admin'): ?>
        <p><strong>Company:</strong> <?= htmlspecialchars($case['company_name']); ?></p>
    <?php endif; ?>

    <p><strong>Task:</strong> <?= htmlspecialchars($case['task_description']); ?></p>
    <p><strong>Date Added:</strong> <?= htmlspecialchars($case['date']); ?></p>
    <p><strong>Available Date:</strong> <?= htmlspecialchars($case['due']); ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars($case['status']); ?></p>
    <p><strong>Assigned Support:</strong> <?= htmlspecialchars($case['assign_support']); ?></p>

    <h4>Contact Person</h4>
    <p><strong>Name:</strong> <?= htmlspecialchars($case['contact_name'] ?? 'No contact'); ?></p>
    <p><strong>Phone Number:</strong> <?= htmlspecialchars($case['phone_no'] ?? 'Not provided'); ?></p>
    <p><strong>Position:</strong> <?= htmlspecialchars($case['position'] ?? 'Not provided'); ?></p>
</div>
