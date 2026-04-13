<?php
require_once 'backend/db_connect.php';

$msg = "";

try {
    // Add blood pressure columns
    $conn->exec("ALTER TABLE health_reports ADD COLUMN bp_systolic INT(11) DEFAULT 120 AFTER temperature");
    $conn->exec("ALTER TABLE health_reports ADD COLUMN bp_diastolic INT(11) DEFAULT 80 AFTER bp_systolic");
    
    // Add respiration rate column
    $conn->exec("ALTER TABLE health_reports ADD COLUMN respiration_rate INT(11) DEFAULT 16 AFTER bp_diastolic");
    
    // Add blood glucose column
    $conn->exec("ALTER TABLE health_reports ADD COLUMN blood_glucose FLOAT DEFAULT 100.0 AFTER respiration_rate");

    $msg = "Success! The Database has been upgraded with the new IoT Sensor columns.";
} catch(PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        $msg = "The Database is already upgraded!";
    } else {
        $msg = "Database Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upgrade DB Sensors | Nexus Health</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body style="padding: 2rem; display: flex; align-items: center; justify-content: center; height: 100vh;">
    <div class="glass-card" style="text-align: center;">
        <h2>IoT Framework Database Upgrade</h2>
        <p style="margin-top: 1rem; color: var(--accent-green); font-size: 1.1rem;"><?php echo $msg; ?></p>
        <div style="margin-top: 2rem;">
            <a href="login.php" class="btn" style="text-decoration: none;">Return to Dashboard</a>
        </div>
    </div>
</body>
</html>
