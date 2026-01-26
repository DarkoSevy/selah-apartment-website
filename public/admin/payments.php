<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';

$auth = new Auth();
$auth->requireAdminLogin();
$db = Database::getInstance();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->addPayment([
        'tenant_id' => $_POST['tenant_id'],
        'amount' => $_POST['amount'],
        'payment_date' => $_POST['payment_date'],
        'payment_method' => $_POST['payment_method'],
        'reference_number' => $_POST['reference_number'],
        'status' => 'completed',
        'notes' => $_POST['notes'] ?? ''
    ]);
    $success = 'Payment recorded successfully!';
}

$tenants = $db->getAllTenants();
$payments = $db->getAllPayments();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f5f7fa; }
        .header { background: #2c3e50; color: white; padding: 15px 0; }
        .container { max-width: 1400px; margin: 0 auto; padding: 0 20px; }
        .header .container { display: flex; justify-content: space-between; align-items: center; }
        .nav { display: flex; gap: 20px; }
        .nav a { color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; }
        .nav a:hover, .nav a.active { background: #34495e; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin: 30px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #f0f0f0; }
        .btn { padding: 8px 16px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; }
        @media (max-width: 968px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h2><?php echo SITE_NAME; ?> - Admin</h2>
            <nav class="nav">
                <a href="/admin/dashboard.php">Dashboard</a>
                <a href="/admin/tenants.php">Tenants</a>
                <a href="/admin/payments.php" class="active">Payments</a>
                <a href="/admin/communications.php">Communications</a>
                <a href="/admin/maintenance.php">Maintenance</a>
                <a href="/admin/logout.php">Logout</a>
            </nav>
        </div>
    </div>
    
    <div class="container">
        <div class="grid">
            <div class="card">
                <h2>Record Payment</h2>
                <?php if ($success): ?><div class="alert-success"><?php echo $success; ?></div><?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Tenant *</label>
                        <select name="tenant_id" required>
                            <option value="">Select tenant...</option>
                            <?php foreach ($tenants as $t): ?>
                                <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['first_name'] . ' ' . $t['last_name'] . ' - ' . $t['unit_number']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Amount *</label>
                        <input type="number" name="amount" required>
                    </div>
                    <div class="form-group">
                        <label>Payment Date *</label>
                        <input type="date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select name="payment_method" required>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Mobile Money">Mobile Money</option>
                            <option value="Cash">Cash</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Reference Number *</label>
                        <input type="text" name="reference_number" required>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <input type="text" name="notes">
                    </div>
                    <button type="submit" class="btn">Record Payment</button>
                </form>
            </div>
            
            <div class="card">
                <h2>All Payments</h2>
                <table>
                    <thead>
                        <tr><th>Date</th><th>Tenant</th><th>Amount</th><th>Method</th><th>Reference</th><th>Proof</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $p): 
                            $tenant = $db->getTenantById($p['tenant_id']);
                        ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($p['payment_date'])); ?></td>
                                <td><?php echo $tenant ? htmlspecialchars($tenant['first_name'] . ' ' . $tenant['last_name']) : 'N/A'; ?></td>
                                <td><strong><?php echo number_format($p['amount']); ?> RWF</strong></td>
                                <td><?php echo $p['payment_method']; ?></td>
                                <td><?php echo $p['reference_number']; ?></td>
                                <td>
                                    <?php if (!empty($p['proof_of_payment'])): ?>
                                        <a href="<?php echo $p['proof_of_payment']; ?>" target="_blank" class="btn" style="padding: 4px 10px; font-size: 12px; background: #27ae60;">
                                            <i class="fas fa-file-invoice"></i> View Proof
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #999; font-size: 12px;">No proof</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
