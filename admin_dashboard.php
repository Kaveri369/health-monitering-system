<?php
session_start();
require_once 'backend/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Delete User manually
if (isset($_GET['delete_user'])) {
    $del_id = intval($_GET['delete_user']);
    $del = $conn->prepare("DELETE FROM users WHERE id = :id AND role != 'admin'");
    $del->bindParam(':id', $del_id);
    $del->execute();
    header("Location: admin_dashboard.php");
    exit();
}

// Handle Broadcast
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['alert_msg'])) {
    $msg = $_POST['alert_msg'];
    $ins = $conn->prepare("INSERT INTO system_alerts (message) VALUES (:msg)");
    $ins->bindParam(':msg', $msg);
    $ins->execute();
}

// Handle Maintenance Toggle
if (isset($_GET['toggle_maint'])) {
    $current = $conn->query("SELECT setting_value FROM system_settings WHERE setting_key = 'maintenance_mode'")->fetchColumn();
    $new = ($current == 'on') ? 'off' : 'on';
    $upd = $conn->prepare("UPDATE system_settings SET setting_value = :val WHERE setting_key = 'maintenance_mode'");
    $upd->bindParam(':val', $new);
    $upd->execute();
    header("Location: admin_dashboard.php");
    exit();
}

// Selected User Filter
$selected_user = isset($_GET['view_user']) ? intval($_GET['view_user']) : null;

// Fetch all users
$stmt_users = $conn->query("SELECT * FROM users WHERE role = 'user'");
$users = $stmt_users->fetchAll(PDO::FETCH_ASSOC);

// Fetch maintenance mode
$maintenance_mode = $conn->query("SELECT setting_value FROM system_settings WHERE setting_key = 'maintenance_mode'")->fetchColumn();

// Fetch reports (Filtered or Global)
if ($selected_user) {
    $stmt_reports = $conn->prepare("
        SELECT h.*, u.username 
        FROM health_reports h 
        JOIN users u ON h.user_id = u.id 
        WHERE h.user_id = :uid
        ORDER BY h.created_at DESC
    ");
    $stmt_reports->bindParam(':uid', $selected_user);
    $stmt_reports->execute();
    $reports = $stmt_reports->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt_reports = $conn->query("
        SELECT h.*, u.username 
        FROM health_reports h 
        JOIN users u ON h.user_id = u.id 
        ORDER BY h.created_at DESC LIMIT 50
    ");
    $reports = $stmt_reports->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Nexus Health</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <aside class="sidebar">
        <a href="admin_dashboard.php" class="brand">
            <i class="fa-solid fa-wave-square" style="color: var(--accent-red);"></i>
            <span>Admin Center</span>
        </a>
        <ul class="nav-links">
            <li><a href="admin_dashboard.php" class="nav-link active"><i class="fa-solid fa-users-viewfinder"></i> System Overview</a></li>
            <li><a href="profile.php" class="nav-link"><i class="fa-regular fa-user"></i> My Profile</a></li>
            <li style="margin-top: 2rem;"><a href="logout.php" class="nav-link" style="color: var(--accent-red);"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="main-content" style="padding: 2rem;">
        <h2>Global Medical Overview</h2>
        
        <!-- Action Row -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 2rem;">
            
            <div class="glass-card" style="border: 1px solid var(--accent-cyan);">
                <h3>Broadcast System Alert</h3>
                <form method="POST" style="margin-top: 1rem; display: flex; gap: 1rem;">
                    <input type="text" name="alert_msg" placeholder="Type message to all nodes..." required style="flex: 1; padding: 10px; border-radius: 5px; border: 1px solid var(--panel-border); background: rgba(0,0,0,0.2); color: white;">
                    <button type="submit" class="btn" style="background: var(--accent-cyan); color: #000; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">Broadcast</button>
                </form>
            </div>

            <div class="glass-card" style="display: flex; justify-content: space-between; align-items: center; border: 1px solid <?php echo $maintenance_mode == 'on' ? 'var(--accent-red)' : 'var(--panel-border)'; ?>">
                <div>
                    <h3>System Maintenance Mode</h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 5px;">If ON, normal users will see a warning.</p>
                </div>
                <a href="admin_dashboard.php?toggle_maint=1" class="btn" style="background: <?php echo $maintenance_mode == 'on' ? 'var(--accent-red)' : 'var(--panel-bg)'; ?>; color: white; text-decoration: none;">
                    <?php echo $maintenance_mode == 'on' ? 'DISABLE MAINTENANCE' : 'ENABLE MAINTENANCE'; ?>
                </a>
            </div>
            
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; margin-top: 2rem;">
            
            <!-- Patient Roster -->
            <div class="glass-card">
                <h3 style="margin-bottom: 1rem;">Registered Patients</h3>
                <table class="logs-table">
                    <thead><tr><th>ID/Name</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td>
                                <strong>#<?php echo $user['id']; ?></strong> <?php echo htmlspecialchars($user['username']); ?>
                            </td>
                            <td>
                                <a href="admin_dashboard.php?view_user=<?php echo $user['id']; ?>" style="color: var(--accent-cyan); text-decoration: none; font-size: 0.85rem;"><i class="fa-solid fa-eye"></i> View</a>
                                &nbsp;&nbsp;
                                <a href="admin_dashboard.php?delete_user=<?php echo $user['id']; ?>" onclick="return confirm('Are you sure you want to delete this patient and all their medical records?');" style="color: var(--accent-red); text-decoration: none; font-size: 0.85rem;"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Global / Specific Reports -->
            <div class="glass-card">
                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1rem;">
                    <h3><?php echo $selected_user ? "Specific Patient History" : "Recent Global Diagnostics"; ?></h3>
                    <?php if($selected_user): ?>
                        <a href="admin_dashboard.php" style="color: var(--accent-cyan); text-decoration: none; font-size: 0.9rem;">Clear Filter</a>
                    <?php endif; ?>
                </div>
                
                <table class="logs-table">
                    <thead><tr><th>Patient</th><th>Vitals (HR/SpO2/Temp)</th><th>Status</th><th>Time</th><th>Link</th></tr></thead>
                    <tbody>
                        <?php foreach($reports as $report): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($report['username']); ?></td>
                            <td><?php echo $report['heart_rate'] . ' / ' . $report['spo2'].'% / ' . $report['temperature'].'C'; ?></td>
                            <td>
                                <?php 
                                    $badge = 'badge-active';
                                    if ($report['health_status'] == 'Moderate') $badge = 'badge-warning';
                                    if ($report['health_status'] == 'Bad') $badge = 'badge-error';
                                ?>
                                <span class="badge <?php echo $badge; ?>"><?php echo $report['health_status']; ?></span>
                            </td>
                            <td style="font-size: 0.8rem; color: var(--text-muted);"><?php echo $report['created_at']; ?></td>
                            <td><a href="view_report.php?id=<?php echo $report['id']; ?>" style="color: var(--accent-cyan);"><i class="fa-solid fa-up-right-from-square"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($reports) == 0): ?>
                        <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No reports found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
        </div>
    </main>
</body>
</html>
