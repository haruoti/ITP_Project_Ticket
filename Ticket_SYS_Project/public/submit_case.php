<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
    header("Location: login.php");
    exit();
}

// Fetch contact persons related to the logged-in company
$company_id = $_SESSION['company_id'];
$stmt = $pdo->prepare("SELECT id, contact_name FROM contact_person WHERE company_id = ?");
$stmt->execute([$company_id]);
$contact_persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_description = $_POST['task_description'];
    $date = $_POST['date'];
    $due = $_POST['due'];
    $contact_person_id = $_POST['contact_person'];

    $stmt = $pdo->prepare("INSERT INTO job_case (company_id, task_description, date, due, contact_person_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$company_id, $task_description, $date, $due, $contact_person_id]);

    header("Location: view_cases.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submit Job Case - Ticket System</title>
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
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Heading */
        h2 {
            text-align: center;
            color: #000000ff;
            margin-bottom: 20px;
        }

        /* Form styling */
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Label styling */
        .form-group {
            width: 90%;
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        .form-group label {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
            color: #333;
        }

        /* Inputs and textarea */
        form textarea,
        form input[type="date"],
        form input[type="datetime-local"],
        form select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            resize: none;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }

        form textarea {
            min-height: 80px;
        }

        /* Dropdown customization */
        form select {
            appearance: none; /* Removes default browser arrow */
            background-color: #fff;
            background-image: url("data:image/svg+xml;charset=US-ASCII,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16'><polygon points='0,0 16,0 8,8' fill='%23333'/></svg>");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 12px;
            cursor: pointer;
        }

        form select:focus {
            border-color: #ff8800;
            box-shadow: 0 0 5px rgba(255, 136, 0, 0.5);
            outline: none;
        }

        /* For disabled placeholder option */
        form select option[disabled] {
            color: #aaa;
        }

        /* Button styling */
        form button {
            background: #ff8800ff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            transition: background 0.3s ease;
        }

        form button:hover {
            background: #af5e02ff;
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
            transition: background 0.3s ease;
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

            .form-group {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Submit New Job Case</h2>
        <form method="POST">
            <!-- Task Description -->
            <div class="form-group">
                <label for="task_description">Task Description</label>
                <textarea id="task_description" name="task_description" placeholder="Enter task details" required></textarea>
            </div>

            <!-- Date -->
            <div class="form-group">
                <label for="date">Date</label>
                <input id="date" type="date" name="date" required>
            </div>

            <!-- Due Date & Time -->
            <div class="form-group">
                <label for="due">Due Date & Time</label>
                <input id="due" type="datetime-local" name="due" required>
            </div>

            <!-- Contact Person -->
            <div class="form-group">
                <label for="contact_person">Contact Person</label>
                <select name="contact_person" id="contact_person" required>
                    <option value="" disabled selected>Select Contact Person</option>
                    <?php foreach ($contact_persons as $person): ?>
                        <option value="<?= htmlspecialchars($person['id']); ?>">
                            <?= htmlspecialchars($person['contact_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Submit Button -->
            <button type="submit">Submit</button>
        </form>

        <div style="text-align:center;">
            <a href="dashboard.php" class="back-link">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
