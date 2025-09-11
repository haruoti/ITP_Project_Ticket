<?php
session_start();
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['company_id'] = $user['company_id'];

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Ticket System</title>
    <style>
        /* General body styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('../picture/background.jpg') no-repeat center center / cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
            overflow: hidden;
            animation: moveBackground 30s linear infinite;
        }

        /* Animated moving background */
        @keyframes moveBackground {
            0% { background-position: 0% 0%; }
            50% { background-position: 100% 100%; }
            100% { background-position: 0% 0%; }
        }

        /* Logo at top-left */
        .logo {
            position: absolute;
            top: 15px;
            left: 15px;
            width: 120px;
            height: auto;
            z-index: 10;
        }

        /* Glassy login container */
        .login-container {
            background: rgba(255, 255, 255, 0.15); /* Slightly transparent for glass look */
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            width: 340px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.25);
            z-index: 5;
        }

        .login-container h2 {
            margin-bottom: 20px;
            color: white;
            font-weight: bold;
            text-shadow: 0 0 5px rgba(0,0,0,0.5);
        }

        /* Glassy input fields */
        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.25); /* Transparent but readable */
            color: #fff; /* White text for contrast */
            font-size: 15px;
            font-weight: 500;
            outline: none;
            transition: background 0.3s ease, box-shadow 0.3s ease, transform 0.2s ease;
        }

        /* Input hover & focus effect */
        .login-container input[type="text"]:focus,
        .login-container input[type="password"]:focus {
            background: rgba(255, 255, 255, 0.35); /* Slightly more solid when focused */
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.6);
            transform: scale(1.02);
        }

        /* Placeholder text */
        .login-container input::placeholder {
            color: rgba(255, 255, 255, 0.8); /* High contrast placeholder */
            font-weight: 400;
        }

        /* Button styling */
        .login-container button {
            width: 95%;
            padding: 12px;
            background: linear-gradient(135deg, #ff8800, #e07000);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 12px;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .login-container button:hover {
            background: linear-gradient(135deg, #e07000, #c85c00);
            transform: scale(1.05);
        }

        /* Error message */
        .error-message {
            color: #ff4d4d;
            margin-bottom: 12px;
            font-size: 14px;
            text-shadow: 0 0 2px rgba(0,0,0,0.6);
        }
    </style>
</head>
<body>
    <!-- Logo positioned at top-left -->
     <?php include 'logo.php'; ?>
    <div class="login-container">
        <h2>Login</h2>
        <?php if (!empty($error)) echo "<p class='error-message'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
