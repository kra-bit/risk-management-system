<?php
// login.php
session_start();
require_once __DIR__ . '/../app/includes/connect.php'; // Adjust the path as necessary
require_once __DIR__ . '/../app/helpers/log_action.php';

logAction("Accessed Login Page");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $params = array($username);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt && $user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            switch ($user['role']) {
                case 'admin':
                    header("Location: admin_dashboard.php");
                    break;
                case 'analyst':
                    header("Location: analyst_dashboard.php");
                    break;
                case 'viewer':
                    header("Location: viewer_dashboard.php");
                    break;
                default:
                    echo "Unknown role. Please contact system admin.";
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            color: white;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-wrapper {
            max-width: 350px;
            margin: 5% auto;
        }
        .card {
            background-color: #1f1f1f;
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.2);
        }
        .card-header {
            background-color: #28a745;
            color: white;
            border-bottom: none;
            text-align: center;
            font-size: 1.25rem;
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }
        .form-label {
            color: white;
        }
        .form-control {
            background-color: #2a2a2a;
            color: white;
            border: 1px solid #444;
        }
        .form-control::placeholder {
            color: #bbb;
        }
        .btn-primary {
            background-color: #28a745;
            border: none;
        }
        .btn-primary:hover {
            background-color: #218838;
        }
        .alert-danger {
            background-color: #dc3545;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="card">
        <div class="card-header">
            Login
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
