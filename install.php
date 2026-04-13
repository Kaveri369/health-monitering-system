<?php
require_once 'backend/db_connect.php';

$msg = "";

try {
    // Delete old admin if exists
    $del = $conn->prepare("DELETE FROM users WHERE username = 'admin'");
    $del->execute();

    // Recreate admin with native server hashing
    $username = 'admin';
    $password = 'admin123';
    $role = 'admin';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $insert = $conn->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
    $insert->bindParam(':username', $username);
    $insert->bindParam(':password', $hashed_password);
    $insert->bindParam(':role', $role);
    
    if($insert->execute()) {
        $msg = "Success! Admin account rebuilt. Credentials: Username: admin | Password: admin123";
    } else {
        $msg = "Error creating admin account.";
    }

    // Try to create an alerts table for the new features
    $conn->exec("CREATE TABLE IF NOT EXISTS system_alerts (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create connection locks
    $conn->exec("CREATE TABLE IF NOT EXISTS system_settings (
        setting_key VARCHAR(50) PRIMARY KEY,
        setting_value VARCHAR(255) NOT NULL
    )");
    
    $conn->exec("INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES ('maintenance_mode', 'off')");

} catch(Exception $e) {
    $msg = "Database Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Install System | Nexus Health</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body style="padding: 2rem; display: flex; align-items: center; justify-content: center; height: 100vh;">
    <div class="glass-card" style="text-align: center;">
        <h2>System Diagnostic & Setup</h2>
        <p style="margin-top: 1rem; color: var(--accent-green); font-size: 1.1rem;"><?php echo $msg; ?></p>
        <div style="margin-top: 2rem;">
            <a href="login.php" class="btn" style="text-decoration: none;">Proceed to Login Screen</a>
        </div>
    </div>
</body>
</html>
