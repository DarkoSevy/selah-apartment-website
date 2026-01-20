<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireAdminLogin();
$db = Database::getInstance();

$tenants = $db->getAllTenants();
$requests = $db->getAllMaintenanceRequests();
$totalOutstanding = 0;
foreach ($tenants as $t) {
    if ($t['balance'] < 0) $totalOutstanding += abs($t['balance']);
}
$pendingRequests = array_filter($requests, fn($r) => $r['status'] === 'pending');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f5f7fa; }
        .header { background: #2c3e50; color: white; padding: 15px 0; }
        .container { max-width: 1400px; margin: 0 auto; padding: 0 20px; }
        .header .container { display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; }
        .nav { display: flex; gap: 20px; align-items: center; }
        .nav a { color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; }
        .nav a:hover, .nav a.active { background: #34495e; }
        .logout-btn { background: #e74c3c !important; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-card h3 { color: #666; font-size: 14px; margin-bottom: 10px; }
        .stat-card .value { font-size: 32px; font-weight: bold; color: #333; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .card h2 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 12px; text-align: left; font-weight: 600; }
        td { padding: 12px; border-bottom: 1px solid #f0f0f0; }
        .btn { padding: 8px 16px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-right: 10px; }
        .btn:hover { background: #5568d3; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h2><?php echo SITE_NAME; ?> - Admin</h2>
            <nav class="nav">
                <a href="/admin/dashboard.php" class="active">Dashboard</a>
                <a href="/admin/tenants.php">Tenants</a>
                <a href="/admin/payments.php">Payments</a>
                <a href="/admin/communications.php">Communications</a>
                <a href="/admin/maintenance.php">Maintenance</a>
                <a href="/admin/logout.php" class="logout-btn">Logout</a>
            </nav>
        </div>
    </div>
    
    <div class="container">
        <h1 style="margin: 30px 0 20px;">Dashboard Overview</h1>
        
        <div class="stats">
            <div class="stat-card">
                <h3>Total Tenants</h3>
                <div class="value"><?php echo count($tenants); ?></div>
            </div>
            <div class="stat-card">
                <h3>Outstanding Balance</h3>
                <div class="value" style="color: #e74c3c;"><?php echo number_format($totalOutstanding); ?> RWF</div>
            </div>
            <div class="stat-card">
                <h3>Pending Requests</h3>
                <div class="value" style="color: #f39c12;"><?php echo count($pendingRequests); ?></div>
            </div>
        </div>
        
        <div class="card">
            <h2><i class="fas fa-users"></i> Tenants</h2>
            <a href="/admin/tenants.php" class="btn">View All Tenants</a>
            <table>
                <thead>
                    <tr><th>Name</th><th>Unit</th><th>Rent</th><th>Balance</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($tenants as $t): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($t['first_name'] . ' ' . $t['last_name']); ?></td>
                            <td><?php echo $t['unit_number']; ?></td>
                            <td><?php echo number_format($t['monthly_rent']); ?> RWF</td>
                            <td style="color: <?php echo $t['balance'] < 0 ? '#e74c3c' : '#27ae60'; ?>">
                                <?php echo number_format($t['balance']); ?> RWF
                            </td>
                            <td><?php echo ucfirst($t['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="card">
            <h2><i class="fas fa-tools"></i> Maintenance Requests</h2>
            <a href="/admin/maintenance.php" class="btn">View All Requests</a>
            <table>
                <thead>
                    <tr><th>Unit</th><th>Issue</th><th>Priority</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($requests, 0, 5) as $r): ?>
                        <tr>
                            <td><?php echo $r['unit_number']; ?></td>
                            <td><?php echo ucfirst($r['issue_type']); ?></td>
                            <td><?php echo ucfirst($r['priority']); ?></td>
                            <td><?php echo ucfirst(str_replace('-', ' ', $r['status'])); ?></td>
                            <td><?php echo date('M d, Y', strtotime($r['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
