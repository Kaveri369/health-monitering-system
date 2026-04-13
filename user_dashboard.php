<?php
session_start();
require_once 'backend/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM health_reports WHERE user_id = :user_id ORDER BY created_at DESC");
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Maintenance Mode
try {
    $maintenance = $conn->query("SELECT setting_value FROM system_settings WHERE setting_key = 'maintenance_mode'")->fetchColumn();
} catch(Exception $e) { $maintenance = 'off'; }

// Fetch latest broadcast
try {
    $latest_alert = $conn->query("SELECT message FROM system_alerts ORDER BY created_at DESC LIMIT 1")->fetchColumn();
} catch(Exception $e) { $latest_alert = null; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard | Nexus Health</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <a href="#" class="brand">
            <i class="fa-solid fa-wave-square"></i>
            <span>Nexus Patient</span>
        </a>
        
        <ul class="nav-links">
            <li>
                <a href="#" class="nav-link active">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>My Vitals</span>
                </a>
            </li>
            <li style="margin-top: 2rem;">
                <a href="logout.php" class="nav-link" style="color: var(--accent-red);">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
        
        <div class="sidebar-footer">
            <p>Logged in as: <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        
        <!-- Topbar -->
        <header class="topbar">
            <h1 class="page-title">Personal Live Telemetry</h1>
            
            <div class="topbar-right">
                <!-- AI Health Check Form -->
                <form id="health-check-form" action="generate_report.php" method="POST" style="display: flex;">
                    <input type="hidden" name="heart_rate" id="form-hr" value="72">
                    <input type="hidden" name="spo2" id="form-spo2" value="98">
                    <input type="hidden" name="temperature" id="form-temp" value="36.5">
                    <input type="hidden" name="bp_sys" id="form-bpsys" value="120">
                    <input type="hidden" name="bp_dia" id="form-bpdia" value="80">
                    <input type="hidden" name="resp" id="form-resp" value="16">
                    <input type="hidden" name="glucose" id="form-gl" value="100">

                    <button type="submit" class="status-indicator" style="background: var(--accent-cyan); color: #000; cursor: pointer; border: none; font-weight: 600;">
                        <i class="fa-solid fa-robot"></i>
                        <span>Run AI Health Check</span>
                    </button>
                </form>

                <a href="profile.php" class="profile-icon" style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--text-main); text-decoration: none;">
                    <i class="fa-regular fa-user"></i>
                </a>
            </div>
        </header>

        <!-- Dashboard Grid -->
        <div class="dashboard-container">
            
            <?php if($maintenance == 'on'): ?>
            <div class="glass-card" style="grid-column: span 12; border-left: 4px solid var(--accent-red); margin-bottom: 1rem; background: rgba(239, 68, 68, 0.1);">
                <h3 style="color: var(--accent-red);"><i class="fa-solid fa-triangle-exclamation"></i> System In Maintenance Mode</h3>
                <p style="margin-top: 5px;">Some services may be temporarily unavailable or delayed while the clinical administration upgrades the backend.</p>
            </div>
            <?php endif; ?>

            <?php if($latest_alert): ?>
            <div class="glass-card" style="grid-column: span 12; border-left: 4px solid var(--accent-cyan); margin-bottom: 1rem;">
                <h3 style="color: var(--accent-cyan);"><i class="fa-solid fa-satellite-dish"></i> GLOBAL BROADCAST</h3>
                <p style="margin-top: 5px; font-weight: 500;"><?php echo htmlspecialchars($latest_alert); ?></p>
            </div>
            <?php endif; ?>

            <!-- Sensor 1: Heart Rate -->
            <div class="glass-card vital-card" style="grid-column: span 4;">
                <div class="vital-header">
                    <span class="vital-title">Heart Rate (Pulse Sensor)</span>
                    <div class="vital-icon icon-red">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                </div>
                <div class="vital-value-container">
                    <span class="vital-value" id="bpm-val">72</span>
                    <span class="vital-unit">bpm</span>
                </div>
            </div>

            <!-- Sensor 2: SpO2 -->
            <div class="glass-card vital-card" style="grid-column: span 4;">
                <div class="vital-header">
                    <span class="vital-title">Blood Oxygen (SpO2)</span>
                    <div class="vital-icon icon-cyan">
                        <i class="fa-solid fa-lungs"></i>
                    </div>
                </div>
                <div class="vital-value-container">
                    <span class="vital-value" id="spo2-val">98</span>
                    <span class="vital-unit">%</span>
                </div>
            </div>

            <!-- Sensor 3: Body Temperature -->
            <div class="glass-card vital-card" style="grid-column: span 4;">
                <div class="vital-header">
                    <span class="vital-title">Body Temp (LM35)</span>
                    <div class="vital-icon icon-orange">
                        <i class="fa-solid fa-temperature-half"></i>
                    </div>
                </div>
                <div class="vital-value-container">
                    <span class="vital-value" id="temp-val">36.5</span>
                    <span class="vital-unit">°C</span>
                </div>
            </div>

            <!-- Sensor 4: Blood Pressure -->
            <div class="glass-card vital-card" style="grid-column: span 4;">
                <div class="vital-header">
                    <span class="vital-title">Blood Pressure</span>
                    <div class="vital-icon icon-red" style="background: rgba(220, 38, 38, 0.2);">
                        <i class="fa-solid fa-droplet"></i>
                    </div>
                </div>
                <div class="vital-value-container">
                    <span class="vital-value" id="bpsys-val">120</span>
                    <span class="vital-value" style="color: var(--text-muted); font-size: 1.5rem; margin: 0 2px;">/</span>
                    <span class="vital-value" id="bpdia-val" style="font-size: 1.8rem;">80</span>
                    <span class="vital-unit">mmHg</span>
                </div>
            </div>

            <!-- Sensor 5: Respiration Rate -->
            <div class="glass-card vital-card" style="grid-column: span 4;">
                <div class="vital-header">
                    <span class="vital-title">Respiration Rate</span>
                    <div class="vital-icon icon-teal">
                        <i class="fa-solid fa-wind"></i>
                    </div>
                </div>
                <div class="vital-value-container">
                    <span class="vital-value" id="resp-val">16</span>
                    <span class="vital-unit">breaths/min</span>
                </div>
            </div>

            <!-- Sensor 6: Blood Glucose -->
            <div class="glass-card vital-card" style="grid-column: span 4;">
                <div class="vital-header">
                    <span class="vital-title">Blood Sugar</span>
                    <div class="vital-icon icon-cyan" style="background: rgba(59, 130, 246, 0.2); color: #60a5fa;">
                        <i class="fa-solid fa-cubes-stacked"></i>
                    </div>
                </div>
                <div class="vital-value-container">
                    <span class="vital-value" id="gl-val">100.5</span>
                    <span class="vital-unit">mg/dL</span>
                </div>
            </div>

            <!-- Main Live Chart -->
            <div class="glass-card chart-container-large" style="grid-column: span 12;">
                <div class="chart-header">
                    <span class="chart-title">Real-time ECG & Pulse Stream</span>
                </div>
                <div class="chart-wrapper">
                    <canvas id="ecgChart"></canvas>
                </div>
            </div>

            <!-- History Table -->
            <div class="glass-card" style="grid-column: span 12; margin-top: 1rem;">
                <h3 style="margin-bottom: 1rem;">My Health Report History</h3>
                <?php if(count($history) > 0): ?>
                <table class="logs-table">
                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>Date & Time</th>
                            <th>Vitals (HR / SpO2 / Temp)</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($history as $row): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td><?php echo $row['heart_rate'] . ' / ' . $row['spo2'].'% / ' . $row['temperature'].'C'; ?></td>
                            <td>
                                <?php 
                                    $badge = 'badge-active';
                                    if ($row['health_status'] == 'Moderate') $badge = 'badge-warning';
                                    if ($row['health_status'] == 'Bad') $badge = 'badge-error';
                                ?>
                                <span class="badge <?php echo $badge; ?>"><?php echo $row['health_status']; ?></span>
                            </td>
                            <td>
                                <a href="view_report.php?id=<?php echo $row['id']; ?>" style="color: var(--accent-cyan); text-decoration: none;">View Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p style="color: var(--text-muted);">No reports generated yet. Run an AI Health Check above.</p>
                <?php endif; ?>
            </div>

        </div>
    </main>

    <script src="js/main.js"></script>
    <script>
        // Update hidden form fields continuously so the AI check submits the latest random data
        setInterval(() => {
            document.getElementById('form-hr').value = document.getElementById('bpm-val').textContent;
            document.getElementById('form-spo2').value = document.getElementById('spo2-val').textContent;
            document.getElementById('form-temp').value = document.getElementById('temp-val').textContent;
            document.getElementById('form-bpsys').value = document.getElementById('bpsys-val').textContent;
            document.getElementById('form-bpdia').value = document.getElementById('bpdia-val').textContent;
            document.getElementById('form-resp').value = document.getElementById('resp-val').textContent;
            document.getElementById('form-gl').value = document.getElementById('gl-val').textContent;
        }, 1000);
    </script>
</body>
</html>
