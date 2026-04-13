<?php
session_start();
require_once 'backend/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$report_id = $_GET['id'] ?? null;
if (!$report_id) {
    header("Location: user_dashboard.php");
    exit();
}

// Fetch report
if ($_SESSION['role'] === 'admin') {
    $stmt = $conn->prepare("SELECT * FROM health_reports WHERE id = :id");
    $stmt->bindParam(':id', $report_id);
} else {
    $stmt = $conn->prepare("SELECT * FROM health_reports WHERE id = :id AND user_id = :user_id");
    $stmt->bindParam(':id', $report_id);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
}
$stmt->execute();
$report = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$report) {
    echo "Report not found or access denied.";
    exit();
}

// Determine colors
$status_color = 'var(--accent-green)';
if ($report['health_status'] == 'Moderate') $status_color = 'var(--accent-orange)';
if ($report['health_status'] == 'Bad') $status_color = 'var(--accent-red)';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Report | Nexus Health</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body style="padding: 2rem;">
    <div class="glass-card" style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--panel-border); padding-bottom: 1rem;">
            <h2>Clinical Health Report #<?php echo $report['id']; ?></h2>
            <?php $back = $_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>
            <a href="<?php echo $back; ?>" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <div class="glass-card">
                <h3 style="color: var(--text-muted); margin-bottom: 1rem;">Recorded Vitals</h3>
                <p><strong>Heart Rate:</strong> <?php echo $report['heart_rate']; ?> bpm</p>
                <p><strong>Blood Oxygen:</strong> <?php echo $report['spo2']; ?>%</p>
                <p><strong>Body Temp:</strong> <?php echo $report['temperature']; ?> °C</p>
                
                <hr style="border: 0; border-top: 1px dashed var(--panel-border); margin: 0.5rem 0;">
                
                <p><strong>Blood Pressure:</strong> <?php echo $report['bp_systolic'] . ' / ' . $report['bp_diastolic']; ?> mmHg</p>
                <p><strong>Respiration Rate:</strong> <?php echo $report['respiration_rate']; ?> bpm</p>
                <p><strong>Blood Glucose:</strong> <?php echo $report['blood_glucose']; ?> mg/dL</p>
                
                <p style="margin-top: 1rem; color: var(--text-muted); font-size: 0.8rem;">Captured at: <?php echo $report['created_at']; ?></p>
            </div>
            
            <div class="glass-card" style="border-left: 4px solid <?php echo $status_color; ?>;">
                <h3 style="color: var(--text-muted); margin-bottom: 1rem;">System Diagnosis</h3>
                <h1 style="color: <?php echo $status_color; ?>; font-size: 2.5rem; margin-bottom: 0.5rem;">
                    <?php echo $report['health_status']; ?>
                </h1>
                <p style="font-weight: 500;">Overall Health Status Indicator</p>
            </div>
        </div>

        <div class="glass-card" style="background: rgba(0,0,0,0.2);">
            <h3 style="color: var(--text-muted); margin-bottom: 1rem;">Recommended Precautions</h3>
            <p style="line-height: 1.6; font-size: 1.1rem; color: var(--text-main);">
                <?php echo htmlspecialchars($report['precautions']); ?>
            </p>
        </div>
        
        <div style="margin-top: 2rem; text-align: center;">
            <button onclick="window.print()" class="btn" style="background: var(--accent-blue); padding: 10px 20px; border: none; border-radius: 5px; color: white; cursor: pointer;">
                <i class="fa-solid fa-print"></i> Print Report
            </button>
        </div>
    </div>
</body>
</html>
