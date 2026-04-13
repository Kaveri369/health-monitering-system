<?php
session_start();
require_once 'backend/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
$stmt->bindParam(':id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle Profile Update
$msg = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['new_password'])) {
    if (!empty($_POST['new_password'])) {
        $hashed = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET password = :pw WHERE id = :id");
        $update->bindParam(':pw', $hashed);
        $update->bindParam(':id', $user_id);
        if ($update->execute()) {
            $msg = "Password updated successfully.";
        }
    }
}

// Ensure "Back" goes to correct dashboard
$back_link = ($_SESSION['role'] === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Nexus Health</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body style="padding: 2rem;">
    <div class="glass-card" style="max-width: 600px; margin: 0 auto;">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--panel-border); padding-bottom: 1rem;">
            <h2>User Profile</h2>
            <a href="<?php echo $back_link; ?>" style="color: var(--text-muted); text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
        </div>
        
        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="width: 100px; height: 100px; background: rgba(6, 182, 212, 0.2); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--accent-cyan); margin-bottom: 1rem;">
                <i class="fa-regular fa-user"></i>
            </div>
            <h3><?php echo htmlspecialchars($user['username']); ?></h3>
            <p style="color: var(--text-muted); text-transform: capitalize; margin-top: 5px;">Role: <?php echo htmlspecialchars($user['role']); ?></p>
            <p style="color: var(--text-muted); font-size: 0.85rem;">Member since: <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
        </div>

        <?php if($msg): ?>
            <p style="color: var(--accent-green); text-align: center; margin-bottom: 1rem;"><?php echo $msg; ?></p>
        <?php endif; ?>

        <form method="POST" action="profile.php" style="display: flex; flex-direction: column; gap: 1rem;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
                <label style="color: var(--text-muted); font-size: 0.9rem;">Change Password</label>
                <input type="password" name="new_password" placeholder="Enter new password to change..." style="background: rgba(0,0,0,0.2); border: 1px solid var(--panel-border); color: var(--text-main); padding: 12px; border-radius: var(--border-radius-sm); font-family: inherit;">
            </div>
            <button type="submit" class="btn" style="background: var(--accent-cyan); color: #000; border: none; padding: 12px; border-radius: var(--border-radius-sm); cursor: pointer; font-weight: 600;">Update Profile</button>
        </form>

    </div>
</body>
</html>
