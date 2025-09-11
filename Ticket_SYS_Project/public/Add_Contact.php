<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
    header("Location: login.php");
    exit();
}

$company_id = $_SESSION['company_id'];
$message = "";
$edit_mode = false;
$edit_contact = null;

/* -------------------------
   ADD NEW CONTACT PERSON
-------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_contact'])) {
    $contact_name = trim($_POST['contact_name']);
    $phone_no = trim($_POST['phone_no']);
    $position = trim($_POST['position']);

    if (!empty($contact_name) && !empty($phone_no) && !empty($position)) {
        $stmt = $pdo->prepare("
            INSERT INTO contact_person (company_id, contact_name, phone_no, position)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$company_id, $contact_name, $phone_no, $position]);
        $message = "New contact person added successfully!";
    } else {
        $message = "Please fill in all fields.";
    }
}

/* -------------------------
   EDIT CONTACT PERSON (LOAD DATA)
-------------------------- */
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];

    // Ensure contact belongs to this company
    $stmt = $pdo->prepare("SELECT * FROM contact_person WHERE id = ? AND company_id = ?");
    $stmt->execute([$edit_id, $company_id]);
    $edit_contact = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($edit_contact) {
        $edit_mode = true;
    } else {
        $message = "Invalid contact person selected.";
    }
}

/* -------------------------
   UPDATE CONTACT PERSON
-------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_contact'])) {
    $contact_id = $_POST['contact_id'];
    $contact_name = trim($_POST['contact_name']);
    $phone_no = trim($_POST['phone_no']);
    $position = trim($_POST['position']);

    if (!empty($contact_name) && !empty($phone_no) && !empty($position)) {
        $stmt = $pdo->prepare("
            UPDATE contact_person 
            SET contact_name = ?, phone_no = ?, position = ?
            WHERE id = ? AND company_id = ?
        ");
        $stmt->execute([$contact_name, $phone_no, $position, $contact_id, $company_id]);

        $message = "Contact person updated successfully!";
        $edit_mode = false;
    } else {
        $message = "Please fill in all fields.";
    }
}

/* -------------------------
   DELETE CONTACT PERSON
-------------------------- */
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // Ensure the contact belongs to the current company
    $stmt = $pdo->prepare("DELETE FROM contact_person WHERE id = ? AND company_id = ?");
    $stmt->execute([$delete_id, $company_id]);

    $message = "Contact person deleted successfully!";
}

/* -------------------------
   FETCH ALL CONTACT PERSONS
-------------------------- */
$stmt = $pdo->prepare("SELECT * FROM contact_person WHERE company_id = ? ORDER BY contact_name ASC");
$stmt->execute([$company_id]);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Contact Persons - Ticket System</title>
    <style>
        /* Body with background image */
        body {
            font-family: Arial, sans-serif;
            background: url('../picture/background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Container */
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Heading */
        h2 {
            text-align: center;
            color: #000;
            margin-bottom: 20px;
        }

        /* Message */
        .message {
            text-align: center;
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }

        /* Form */
        form {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="tel"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        /* Submit button */
        button {
            background: #049c1eff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #01bb20ff;
        }

        /* Table */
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
            background: #f9f9f9;
        }

        /* Action buttons */
        .action-btn {
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            color: white;
        }

        .edit-btn {
            background: #007bff;
        }

        .edit-btn:hover {
            background: #0056b3;
        }

        .delete-btn {
            background: #e74c3c;
        }

        .delete-btn:hover {
            background: #c0392b;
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

        /* Responsive adjustments */
        @media (max-width: 600px) {
            .container {
                width: 90%;
                padding: 15px;
            }

            table th, table td {
                font-size: 14px;
                padding: 8px;
            }

            button, .back-link {
                width: 100%;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <?php include 'logo.php'; ?>
    <div class="container">
        <h2>Manage Contact Persons</h2>
        <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

        <!-- Add or Edit Contact Person Form -->
        <form method="POST">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="contact_id" value="<?= htmlspecialchars($edit_contact['id']); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="contact_name">Contact Name</label>
                <input type="text" id="contact_name" name="contact_name" 
                       value="<?= $edit_mode ? htmlspecialchars($edit_contact['contact_name']) : ''; ?>" 
                       placeholder="Enter contact name" required>
            </div>

            <div class="form-group">
                <label for="phone_no">Phone Number</label>
                <input type="tel" id="phone_no" name="phone_no" 
                       value="<?= $edit_mode ? htmlspecialchars($edit_contact['phone_no']) : ''; ?>" 
                       placeholder="Enter phone number" required>
            </div>

            <div class="form-group">
                <label for="position">Position</label>
                <input type="text" id="position" name="position" 
                       value="<?= $edit_mode ? htmlspecialchars($edit_contact['position']) : ''; ?>" 
                       placeholder="Enter position" required>
            </div>

            <?php if ($edit_mode): ?>
                <button type="submit" name="update_contact">Update Contact Person</button>
                <a href="Add_contact.php" class="back-link" style="margin-top: 10px; text-align: center;">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_contact">Add Contact Person</button>
            <?php endif; ?>
        </form>

        <!-- Existing Contact Persons Table -->
        <h3>Existing Contact Persons</h3>
        <table>
            <tr>
                <th>Name</th>
                <th>Phone Number</th>
                <th>Position</th>
                <th>Action</th>
            </tr>
            <?php if (!empty($contacts)): ?>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><?= htmlspecialchars($contact['contact_name']); ?></td>
                        <td><?= htmlspecialchars($contact['phone_no']); ?></td>
                        <td><?= htmlspecialchars($contact['position']); ?></td>
                        <td>
                            <a href="?edit_id=<?= $contact['id']; ?>" class="action-btn edit-btn">Edit</a>
                            <a href="?delete_id=<?= $contact['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this contact person?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">No contact persons added yet.</td>
                </tr>
            <?php endif; ?>
        </table>

        <div style="text-align:center;">
            <a href="dashboard.php" class="back-link">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
