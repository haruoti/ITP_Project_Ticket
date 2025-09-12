<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    echo "Unauthorized access.";
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid request.";
    exit();
}

$case_id = intval($_GET['id']);
$role = $_SESSION['role'];

if ($role === 'admin') {
    $stmt = $pdo->prepare("SELECT job_case.*, company.company_name, contact_person.contact_name 
                            FROM job_case
                            JOIN company ON job_case.company_id = company.id
                            LEFT JOIN contact_person ON job_case.contact_person_id = contact_person.id
                            WHERE job_case.id = ?");
    $stmt->execute([$case_id]);
} else {
    $stmt = $pdo->prepare("SELECT job_case.*, contact_person.contact_name 
                            FROM job_case
                            LEFT JOIN contact_person ON job_case.contact_person_id = contact_person.id
                            WHERE job_case.id = ? AND job_case.company_id = ?");
    $stmt->execute([$case_id, $_SESSION['company_id']]);
}

$case = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$case) {
    echo "Case not found or access denied.";
    exit();
}
?>

<h3>Case Details</h3>
<p><strong>Task Description:</strong> <?= htmlspecialchars($case['task_description']); ?></p>
<p><strong>Date Added:</strong> <?= htmlspecialchars($case['date']); ?></p>
<p><strong>Available Date:</strong> <?= htmlspecialchars($case['due']); ?></p>
<p><strong>Status:</strong> <?= htmlspecialchars($case['status']); ?></p>
<p><strong>Assigned Support:</strong> <?= htmlspecialchars($case['assign_support']); ?></p>
<p><strong>Contact Person:</strong> <?= htmlspecialchars($case['contact_name'] ?? 'N/A'); ?></p>
<?php if ($role === 'admin'): ?>
    <p><strong>Company:</strong> <?= htmlspecialchars($case['company_name']); ?></p>
<?php endif; ?>
