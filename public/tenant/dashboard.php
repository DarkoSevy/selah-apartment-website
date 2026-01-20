<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireTenantLogin();

$db = Database::getInstance();
$tenant = $auth->getCurrentTenant();
$payments = $db->getPaymentsByTenant($tenant['id'], 3);
$comms = $db->getCommunications(3);

// Calculate payment reminder
$nextPaymentDue = date('Y-m-') . '05'; // 5th of current month
if (date('d') > 5) {
    $nextPaymentDue = date('Y-m-05', strtotime('+1 month'));
}
$daysUntilDue = floor((strtotime($nextPaymentDue) - time()) / 86400);
$isOverdue = $tenant['balance'] < 0;
$showReminder = $isOverdue || $daysUntilDue <= 7;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f5f7fa; }
        .header { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 15px 0; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .header .container { display: flex; justify-content: space-between; align-items: center; }
        .header h2 { color: #667eea; }
        .nav { display: flex; gap: 20px; align-items: center; }
        .nav a { color: #333; text-decoration: none; }
        .logout-btn { background: #e74c3c; color: white; padding: 8px 20px; border-radius: 5px; }
        .welcome { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 40px; border-radius: 15px; margin: 30px 0; }
        .payment-reminder { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px 20px; margin: 20px 0; border-radius: 8px; }
        .payment-reminder.overdue { background: #f8d7da; border-left-color: #dc3545; }
        .payment-reminder h3 { margin-bottom: 10px; color: #856404; }
        .payment-reminder.overdue h3 { color: #721c24; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-card h3 { color: #666; font-size: 14px; margin-bottom: 10px; }
        .stat-card .value { font-size: 28px; font-weight: bold; color: #333; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .card h2 { margin-bottom: 20px; color: #333; }
        .list-item { padding: 15px 0; border-bottom: 1px solid #f0f0f0; }
        .list-item:last-child { border-bottom: none; }
        .btn-group { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px; }
        .btn { padding: 15px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; text-align: center; display: block; }
        .btn:hover { background: #5568d3; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h2><?php echo SITE_NAME; ?> - Tenant Portal</h2>
            <nav class="nav">
                <a href="/tenant/dashboard.php"><strong>Dashboard</strong></a>
                <a href="/tenant/payments.php">Payments</a>
                <a href="/tenant/communications.php">Messages</a>
                <a href="/tenant/maintenance.php">Maintenance</a>
                <a href="/tenant/documents.php">Documents</a>
                <a href="/tenant/profile.php">Profile</a>
                <a href="/tenant/logout.php" class="logout-btn">Logout</a>
            </nav>
        </div>
    </div>
    
    <div class="container">
        <div class="welcome">
            <h1>Welcome, <?php echo htmlspecialchars($tenant['first_name']); ?>! 👋</h1>
            <p>Unit <?php echo $tenant['unit_number']; ?> - Your account overview</p>
        </div>
        
        <?php if ($showReminder): ?>
            <div class="payment-reminder <?php echo $isOverdue ? 'overdue' : ''; ?>">
                <h3><i class="fas fa-<?php echo $isOverdue ? 'exclamation-triangle' : 'bell'; ?>"></i> Payment Reminder</h3>
                <?php if ($isOverdue): ?>
                    <p><strong>You have an outstanding balance of <?php echo number_format(abs($tenant['balance'])); ?> RWF.</strong> Please make your payment as soon as possible.</p>
                <?php elseif ($daysUntilDue <= 7): ?>
                    <p>Your rent payment of <?php echo number_format($tenant['monthly_rent']); ?> RWF is due on <?php echo date('F jS', strtotime($nextPaymentDue)); ?> (<?php echo $daysUntilDue; ?> days).</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <div class="stats">
            <div class="stat-card">
                <h3>Current Balance</h3>
                <div class="value" style="color: <?php echo $tenant['balance'] < 0 ? '#e74c3c' : '#27ae60'; ?>">
                    <?php echo number_format(abs($tenant['balance'])); ?> RWF
                </div>
            </div>
            <div class="stat-card">
                <h3>Monthly Rent</h3>
                <div class="value"><?php echo number_format($tenant['monthly_rent']); ?> RWF</div>
            </div>
            <div class="stat-card">
                <h3>Last Payment</h3>
                <div class="value" style="font-size: 18px;">
                    <?php echo !empty($payments) ? date('M d, Y', strtotime($payments[0]['payment_date'])) : 'N/A'; ?>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2><i class="fas fa-receipt"></i> Recent Payments</h2>
            <?php foreach ($payments as $p): ?>
                <div class="list-item">
                    <strong><?php echo number_format($p['amount']); ?> RWF</strong> - 
                    <?php echo $p['payment_method']; ?> -
                    <?php echo date('M d, Y', strtotime($p['payment_date'])); ?>
                </div>
            <?php endforeach; ?>
            <a href="/tenant/payments.php" style="margin-top: 15px; display: inline-block; color: #667eea;">View All →</a>
        </div>
        
        <div class="card">
            <h2><i class="fas fa-bullhorn"></i> Recent Announcements</h2>
            <?php foreach ($comms as $c): ?>
                <div class="list-item">
                    <strong><?php echo htmlspecialchars($c['title']); ?></strong>
                    <?php if ($c['is_urgent']): ?><span style="background:#fee;color:#c00;padding:2px 8px;border-radius:12px;font-size:11px;margin-left:10px;">URGENT</span><?php endif; ?>
                    <div style="color:#666;font-size:13px;margin-top:5px;"><?php echo date('M d, Y', strtotime($c['created_at'])); ?></div>
                </div>
            <?php endforeach; ?>
            <a href="/tenant/communications.php" style="margin-top: 15px; display: inline-block; color: #667eea;">View All →</a>
        </div>
        
        <div class="card">
            <h2>Quick Actions</h2>
            <div class="btn-group">
                <a href="/tenant/payments.php" class="btn"><i class="fas fa-history"></i> Payment History</a>
                <a href="/tenant/maintenance.php" class="btn"><i class="fas fa-tools"></i> Request Maintenance</a>
                <a href="/tenant/communications.php" class="btn"><i class="fas fa-envelope"></i> View Messages</a>
                <a href="/tenant/documents.php" class="btn"><i class="fas fa-file-download"></i> My Documents</a>
                <a href="/tenant/profile.php" class="btn"><i class="fas fa-user-cog"></i> Edit Profile</a>
            </div>
        </div>
    </div>
</body>
</html>
