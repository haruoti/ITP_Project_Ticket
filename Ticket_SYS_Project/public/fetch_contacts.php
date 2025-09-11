<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    exit; // Only admin can fetch contacts
}

if (isset($_GET['company_id'])) {
    $company_id = intval($_GET['company_id']);

    $stmt = $pdo->prepare("SELECT id, contact_name FROM contact_person WHERE company_id = ? ORDER BY contact_name ASC");
    $stmt->execute([$company_id]);
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($contacts)) {
        echo '<option value="" disabled selected>Select Contact Person</option>';
        foreach ($contacts as $contact) {
            echo '<option value="' . htmlspecialchars($contact['id']) . '">' . htmlspecialchars($contact['contact_name']) . '</option>';
        }
    } else {
        echo '<option value="" disabled selected>No contacts found</option>';
    }
}
