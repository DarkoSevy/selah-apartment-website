<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireTenantLogin();
$db = Database::getInstance();
$tenant = $auth->getCurrentTenant();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        // Update contact info
        $db->updateTenant($tenant['id'], [
            'first_name' => $_POST['first_name'],
            'last_name' => $_POST['last_name'],
            'phone' => $_POST['phone'],
            'email' => $_POST['email']
        ]);
        $success = 'Profile updated successfully!';
        $tenant = $db->getTenantById($tenant['id']); // Refresh
    } elseif (isset($_POST['change_password'])) {
        // Change password
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (password_verify($current_password, $tenant['password_hash'])) {
            if ($new_password === $confirm_password) {
                if (strlen($new_password) >= 6) {
                    $db->updateTenant($tenant['id'], [
                        'password_hash' => password_hash($new_password, PASSWORD_BCRYPT)
                    ]);
                    $success = 'Password changed successfully!';
                } else {
                    $error = 'Password must be at least 6 characters';
                }
            } else {
                $error = 'New passwords do not match';
            }
        } else {
            $error = 'Current password is incorrect';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f5f7fa; }
        .header { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 15px 0; margin-bottom: 30px; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .header .container { display: flex; justify-content: space-between; align-items: center; }
        .nav { display: flex; gap: 20px; }
        .nav a { color: #333; text-decoration: none; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px; }
        .btn { padding: 12px 24px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; }
        .btn:hover { background: #5568d3; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .alert-error { background: #fee; color: #c00; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .back { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; }
        @media (max-width: 968px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h2><?php echo SITE_NAME; ?></h2>
            <nav class="nav">
                <a href="/tenant/dashboard.php">Dashboard</a>
                <a href="/tenant/payments.php">Payments</a>
                <a href="/tenant/communications.php">Messages</a>
                <a href="/tenant/maintenance.php">Maintenance</a>
                <a href="/tenant/profile.php"><strong>Profile</strong></a>
                <a href="/tenant/logout.php">Logout</a>
            </nav>
        </div>
    </div>
    
    <div class="container">
        <a href="/tenant/dashboard.php" class="back">← Back to Dashboard</a>
        
        <?php if ($success): ?><div class="alert-success"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert-error"><?php echo $error; ?></div><?php endif; ?>
        
        <div class="grid">
            <div class="card">
                <h2><i class="fas fa-user"></i> Profile Information</h2>
                <p style="color:#666;margin-bottom:20px;">Update your contact details</p>
                <form method="POST">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" value="<?php echo htmlspecialchars($tenant['first_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" value="<?php echo htmlspecialchars($tenant['last_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($tenant['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone *</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($tenant['phone']); ?>" required>
                    </div>
                    <button type="submit" name="update_profile" class="btn">
                        <i class="fas fa-save"></i> Update Profile
                    </button>
                </form>
            </div>
            
            <div class="card">
                <h2><i class="fas fa-lock"></i> Change Password</h2>
                <p style="color:#666;margin-bottom:20px;">Update your password</p>
                <form method="POST">
                    <div class="form-group">
                        <label>Current Password *</label>
                        <input type="password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label>New Password * (min 6 characters)</label>
                        <input type="password" name="new_password" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password *</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    <button type="submit" name="change_password" class="btn">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                </form>
                
                <div style="background:#f8f9fa;padding:15px;border-radius:8px;margin-top:20px;font-size:13px;">
                    <strong>Unit Number:</strong> <?php echo $tenant['unit_number']; ?><br>
                    <strong>Lease Start:</strong> <?php echo date('M d, Y', strtotime($tenant['lease_start'])); ?><br>
                    <strong>Lease End:</strong> <?php echo date('M d, Y', strtotime($tenant['lease_end'])); ?><br>
                    <em style="color:#999;font-size:12px;">Contact admin to modify lease details</em>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
