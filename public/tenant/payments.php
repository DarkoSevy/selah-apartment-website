<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireTenantLogin();
$db = Database::getInstance();
$tenant = $auth->getCurrentTenant();
$payments = $db->getPaymentsByTenant($tenant['id']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment History</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f5f7fa; }
        .header { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 15px 0; margin-bottom: 30px; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .header .container { display: flex; justify-content: space-between; align-items: center; }
        .nav { display: flex; gap: 20px; }
        .nav a { color: #333; text-decoration: none; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; padding: 12px; text-align: left; font-weight: 600; }
        td { padding: 12px; border-bottom: 1px solid #f0f0f0; }
        .back { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h2><?php echo SITE_NAME; ?></h2>
            <nav class="nav">
                <a href="/tenant/dashboard.php">Dashboard</a>
                <a href="/tenant/payments.php"><strong>Payments</strong></a>
                <a href="/tenant/communications.php">Messages</a>
                <a href="/tenant/maintenance.php">Maintenance</a>
                <a href="/tenant/documents.php">Documents</a>
                <a href="/tenant/profile.php">Profile</a>
                <a href="/tenant/logout.php">Logout</a>
            </nav>
        </div>
    </div>
    <div class="container">
        <a href="/tenant/dashboard.php" class="back">← Back to Dashboard</a>
        <div class="card">
            <h2>Payment History</h2>
            <table>
                <thead>
                    <tr><th>Date</th><th>Amount</th><th>Method</th><th>Reference</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($p['payment_date'])); ?></td>
                            <td><strong><?php echo number_format($p['amount']); ?> RWF</strong></td>
                            <td><?php echo $p['payment_method']; ?></td>
                            <td><?php echo $p['reference_number']; ?></td>
                            <td><span style="background:#d4edda;color:#155724;padding:4px 12px;border-radius:12px;font-size:12px;"><?php echo ucfirst($p['status']); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
