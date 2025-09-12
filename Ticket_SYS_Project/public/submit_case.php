<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$message = "";

/* --------------------------------
   FETCH COMPANY DATA (FOR ADMIN)
----------------------------------- */
if ($role === 'admin') {
    $company_stmt = $pdo->query("SELECT id, company_name FROM company ORDER BY company_name ASC");
    $companies = $company_stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Company user is limited to their own company
    $company_id = $_SESSION['company_id'];
}

/* --------------------------------
   FETCH CONTACT PERSONS (DEFAULT)
----------------------------------- */
if ($role === 'company') {
    $stmt = $pdo->prepare("SELECT id, contact_name FROM contact_person WHERE company_id = ?");
    $stmt->execute([$company_id]);
    $contact_persons = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $contact_persons = []; // Admin will dynamically load later using JavaScript
}

/* --------------------------------
   HANDLE JOB CASE FORM SUBMISSION
----------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_case'])) {
    $task_description = $_POST['task_description'];
    $due = $_POST['due'];
    $contact_person_id = $_POST['contact_person'];

    // Determine company_id
    $selected_company_id = ($role === 'admin') ? $_POST['company_id'] : $company_id;

    // Insert into job_case
    $stmt = $pdo->prepare("
        INSERT INTO job_case (company_id, task_description, date, due, contact_person_id)
        VALUES (?, ?, NOW(), ?, ?)
    ");
    $stmt->execute([$selected_company_id, $task_description, $due, $contact_person_id]);

    header("Location: view_cases.php");
    exit();
}

/* --------------------------------
   HANDLE ADD CONTACT FORM SUBMISSION
----------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_contact'])) {
    $contact_name = $_POST['contact_name'];
    $phone_no = $_POST['phone_no'];
    $position = $_POST['position'];

    // If admin, use company selected in main form, else use logged in company
    $company_for_contact = ($role === 'admin') ? $_POST['selected_company_hidden'] : $company_id;

    $stmt = $pdo->prepare("
        INSERT INTO contact_person (company_id, contact_name, phone_no, position)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$company_for_contact, $contact_name, $phone_no, $position]);

    $message = "New contact added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submit Job Case - Ticket System</title>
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
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #000;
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

        textarea,
        input[type="datetime-local"],
        input[type="text"],
        input[type="tel"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        textarea { min-height: 80px; }

        /* Submit button */
        button[type="submit"] {
            background: #ff8800;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        button[type="submit"]:hover {
            background: #af5e02;
        }

        /* Back button */
        .back-link {
            display: inline-block;
            margin-top: 20px;
            background: #ccc;
            color: #000;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            transition: background 0.3s ease;
        }

        .back-link:hover {
            background: #999;
        }

        /* Add Contact Mini Button */
        .contact-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .add-contact-btn {
            background: none;
            color: #000000ff;
            border: none;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            font-size: 22px;
            cursor: pointer;
            text-align: center;
            line-height: 28px;
            padding: 0;
            transition: background 0.3s ease;
        }

        .add-contact-btn:hover {
            background: #218838;
        }

        /* Modal Styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background: #fff;
            margin: 8% auto;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .modal-content h3 {
            margin-top: 0;
            text-align: center;
        }

        .close-btn {
            float: right;
            font-size: 20px;
            cursor: pointer;
            color: #333;
        }

        .close-btn:hover {
            color: #000;
        }

        @media (max-width: 600px) {
            .container { width: 90%; padding: 15px; }
        }
    </style>

    <script>
        function openModal() {
            const companySelect = document.getElementById('company_id');
            const hiddenInput = document.getElementById('selected_company_hidden');

            // Copy value from main form to hidden input
            if (companySelect) {
                hiddenInput.value = companySelect.value;
            }

            document.getElementById('addContactModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('addContactModal').style.display = 'none';
        }

        // Dynamically load contact persons for admin
        function loadContacts(companyId) {
            const contactSelect = document.getElementById('contact_person');
            contactSelect.innerHTML = '<option>Loading...</option>';

            const xhr = new XMLHttpRequest();
            xhr.open("GET", "fetch_contacts.php?company_id=" + companyId, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    contactSelect.innerHTML = xhr.responseText;
                } else {
                    contactSelect.innerHTML = '<option value="">Error loading contacts</option>';
                }
            };
            xhr.send();
        }
    </script>
</head>
<body>
    <?php include 'logo.php'; ?>
    <div class="container">
        <h2>Submit New Job Case</h2>
        <form method="POST">
            <?php if ($role === 'admin'): ?>
                <div class="form-group">
                    <label for="company_id">Select Company</label>
                    <select id="company_id" name="company_id" required onchange="loadContacts(this.value)">
                        <option value="" disabled selected>Select Company</option>
                        <?php foreach ($companies as $company): ?>
                            <option value="<?= htmlspecialchars($company['id']); ?>"><?= htmlspecialchars($company['company_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="task_description">Task Description</label>
                <textarea id="task_description" name="task_description" placeholder="Enter task details" required></textarea>
            </div>

            <div class="form-group">
                <label for="due">Available Date</label>
                <input id="due" type="datetime-local" name="due" required>
            </div>

            <!-- Contact Person Section -->
            <div class="form-group">
                <div class="contact-header">
                    <label for="contact_person">Contact Person</label>
                    <button type="button" class="add-contact-btn" onclick="openModal()">+</button>
                </div>
                <select name="contact_person" id="contact_person" required>
                    <option value="" disabled selected>Select Contact Person</option>
                    <?php if ($role === 'company'): ?>
                        <?php foreach ($contact_persons as $person): ?>
                            <option value="<?= htmlspecialchars($person['id']); ?>"><?= htmlspecialchars($person['contact_name']); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <button type="submit" name="submit_case">Submit</button>
        </form>

        <div style="text-align:center;">
            <a href="dashboard.php" class="back-link">Back to Dashboard</a>
        </div>
    </div>

    <!-- Add Contact Modal -->
    <div id="addContactModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h3>Add New Contact</h3>
            <form method="POST">
                <!-- Hidden input to store company_id from main form -->
                <input type="hidden" id="selected_company_hidden" name="selected_company_hidden">

                <div class="form-group">
                    <label for="contact_name">Contact Name</label>
                    <input type="text" name="contact_name" required placeholder="Enter full name">
                </div>

                <div class="form-group">
                    <label for="phone_no">Phone Number</label>
                    <input type="tel" name="phone_no" required placeholder="Enter phone number">
                </div>

                <div class="form-group">
                    <label for="position">Position</label>
                    <input type="text" name="position" required placeholder="Enter position">
                </div>

                <button type="submit" name="add_contact">Add Contact</button>
            </form>
        </div>
    </div>
</body>
</html>
