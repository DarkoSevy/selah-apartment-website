<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireTenantLogin();
$db = Database::getInstance();
$tenant = $auth->getCurrentTenant();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $db->addMaintenanceRequest([
        'tenant_id' => $tenant['id'],
        'apartment_id' => $tenant['apartment_id'],
        'unit_number' => $tenant['unit_number'],
        'issue_type' => $_POST['issue_type'],
        'description' => $_POST['description'],
        'status' => 'pending',
        'priority' => $_POST['priority']
    ]);
    $success = 'Request submitted successfully!';
}

$requests = $db->getMaintenanceRequestsByTenant($tenant['id']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Maintenance Requests</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f5f7fa; }
        .header { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 15px 0; margin-bottom: 30px; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .header .container { display: flex; justify-content: space-between; align-items: center; }
        .nav { display: flex; gap: 20px; }
        .nav a { color: #333; text-decoration: none; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px; }
        .form-group textarea { min-height: 100px; }
        .btn { width: 100%; padding: 12px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; }
        .btn:hover { background: #5568d3; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .request-item { padding: 15px; border: 1px solid #e0e0e0; border-radius: 8px; margin-bottom: 15px; }
        .status-pending { color: #f39c12; }
        .status-in-progress { color: #3498db; }
        .status-completed { color: #27ae60; }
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
                <a href="/tenant/maintenance.php"><strong>Maintenance</strong></a>
                <a href="/tenant/documents.php">Documents</a>
                <a href="/tenant/profile.php">Profile</a>
                <a href="/tenant/logout.php">Logout</a>
            </nav>
        </div>
    </div>
    <div class="container">
        <a href="/tenant/dashboard.php" class="back">← Back</a>
        <div class="grid">
            <div class="card">
                <h2>Submit Request</h2>
                <?php if ($success): ?><div class="alert-success"><?php echo $success; ?></div><?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Issue Type *</label>
                        <select name="issue_type" required>
                            <option value="">Select...</option>
                            <option value="plumbing">Plumbing</option>
                            <option value="electrical">Electrical</option>
                            <option value="appliance">Appliance</option>
                            <option value="hvac">HVAC</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Priority</label>
                        <select name="priority">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea name="description" required placeholder="Describe the issue..."></textarea>
                    </div>
                    <button type="submit" name="submit" class="btn">Submit Request</button>
                </form>
            </div>
            <div class="card">
                <h2>Your Requests</h2>
                <?php if (empty($requests)): ?>
                    <p style="text-align: center; color: #666; padding: 20px;">No requests yet</p>
                <?php else: ?>
                    <?php foreach ($requests as $r): ?>
                        <div class="request-item">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                <strong><?php echo ucfirst($r['issue_type']); ?></strong>
                                <span class="status-<?php echo $r['status']; ?>"><?php echo ucfirst(str_replace('-', ' ', $r['status'])); ?></span>
                            </div>
                            <p style="color: #666; font-size: 14px; margin-bottom: 10px;"><?php echo htmlspecialchars($r['description']); ?></p>
                            <small style="color: #999;"><?php echo date('M d, Y', strtotime($r['created_at'])); ?></small>
                            <?php if ($r['admin_notes']): ?>
                                <div style="background: #f8f9fa; padding: 10px; margin-top: 10px; border-radius: 5px; font-size: 13px;">
                                    <strong>Admin:</strong> <?php echo htmlspecialchars($r['admin_notes']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
