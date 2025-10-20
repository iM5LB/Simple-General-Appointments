<?php
session_start();
error_log("login.php: Session started");

require_once 'config.php';

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    error_log("login.php: User already logged_in, redirecting to index.php");
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    error_log("login.php: Attempting login with username: $username, password: [hidden]");

    if (!$pdo) {
        error_log("login.php: PDO connection failed, $pdo is null");
        $error = "Database connection failed. Please try again later.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
            if ($stmt === false) {
                error_log("login.php: Failed to prepare statement");
                $error = "Failed to prepare query.";
            } else {
                $stmt->execute([
                    ':username' => $username,
                    ':password' => $password
                ]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user) {
                    error_log("login.php: Login successful for $username, setting session");
                    $_SESSION['logged_in'] = true;
                    $_SESSION['username'] = $user['username'];
                    header('Location: index.php');
                    exit;
                } else {
                    $error = "Invalid username or password.";
                    error_log("login.php: Login failed for $username");
                }
            }
        } catch (PDOException $e) {
            error_log("login.php: PDOException: " . $e->getMessage());
            $error = "An error occurred: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Appointment Management System</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            max-width: 450px;
            width: 100%;
            padding: 40px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h2 {
            color: #007bff;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .login-header p {
            color: #6c757d;
            font-size: 0.95rem;
        }
        .form-control {
            padding: 12px 15px;
            font-size: 1rem;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 10px;
        }
        body.dark-mode .login-card {
            background: #343a40;
        }
        body.dark-mode .login-header h2 {
            color: #4da3ff;
        }
        body.dark-mode .login-header p {
            color: #adb5bd;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>🏥 Hospital System</h2>
                <p>Appointment Management Dashboard</p>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-login">Login</button>
            </form>
            <div class="text-center mt-4">
                <small class="text-muted">Default credentials: <strong>MOH</strong> / <strong>MOH123</strong></small>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>