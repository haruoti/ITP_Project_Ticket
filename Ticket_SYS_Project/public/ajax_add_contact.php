<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    echo "Unauthorized";
    exit();
}

$role = $_SESSION['role'];
$company_id = ($role === 'admin') ? $_POST['company_id'] : $_SESSION['company_id'];

$contact_name = $_POST['contact_name'];
$phone_no = $_POST['phone_no'];
$position = $_POST['position'];

$stmt = $pdo->prepare("INSERT INTO contact_person (company_id, contact_name, phone_no, position) VALUES (?, ?, ?, ?)");
if ($stmt->execute([$company_id, $contact_name, $phone_no, $position])) {
    echo "Contact added successfully!";
} else {
    echo "Failed to add contact.";
}
