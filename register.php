<?php
session_start();
require_once 'backend/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $error = "Username already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // Defaults to user, admin creation can be manual
            
            $insert = $conn->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
            $insert->bindParam(':username', $username);
            $insert->bindParam(':password', $hashed_password);
            $insert->bindParam(':role', $role);
            
            if ($insert->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Error adding user.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | Nexus Health</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .auth-container { display: flex; align-items: center; justify-content: center; min-height: 100vh; width: 100%; }
        .auth-box { width: 400px; }
        .auth-form { display: flex; flex-direction: column; gap: 1.5rem; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group label { color: var(--text-muted); font-size: 0.9rem; }
        .form-group input { background: rgba(0, 0, 0, 0.2); border: 1px solid var(--panel-border); color: var(--text-main); padding: 12px; border-radius: var(--border-radius-sm); font-family: inherit; }
        .btn { background: var(--accent-cyan); color: #000; border: none; padding: 12px; border-radius: var(--border-radius-sm); font-weight: 600; cursor: pointer; transition: var(--transition); }
        .btn:hover { box-shadow: var(--shadow-glow); }
        .error { color: var(--accent-red); font-size: 0.9rem; text-align: center; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="glass-card auth-box">
            <h2 style="text-align: center; margin-bottom: 2rem;">Patient Registration</h2>
            <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
            <form class="auth-form" method="POST" action="register.php">
                <div class="form-group">
                    <label>Choose a Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn">Register Patient</button>
                <p style="text-align: center; font-size: 0.9rem;">
                    Already registered? <a href="login.php" style="color: var(--accent-cyan);">Login</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>
