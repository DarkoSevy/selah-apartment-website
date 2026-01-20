<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireAdminLogin();
$db = Database::getInstance();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->addTenant([
        'email' => $_POST['email'],
        'password_hash' => password_hash($_POST['password'], PASSWORD_BCRYPT),
        'first_name' => $_POST['first_name'],
        'last_name' => $_POST['last_name'],
        'phone' => $_POST['phone'],
        'apartment_id' => $_POST['apartment_id'],
        'unit_number' => $_POST['unit_number'],
        'lease_start' => $_POST['lease_start'],
        'lease_end' => $_POST['lease_end'],
        'security_deposit' => $_POST['security_deposit'],
        'monthly_rent' => $_POST['monthly_rent'],
        'balance' => $_POST['balance'] ?? 0,
        'status' => 'active',
        'last_login' => null
    ]);
    $success = 'Tenant added successfully!';
}

$tenants = $db->getAllTenants();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tenant Management</title>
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
        .btn:hover { background: #5568d3; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal.show { display: flex; align-items: center; justify-content: center; }
        .modal-content { background: white; padding: 30px; border-radius: 12px; max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h2><?php echo SITE_NAME; ?> - Admin</h2>
            <nav class="nav">
                <a href="/admin/dashboard.php">Dashboard</a>
                <a href="/admin/tenants.php" class="active">Tenants</a>
                <a href="/admin/payments.php">Payments</a>
                <a href="/admin/communications.php">Communications</a>
                <a href="/admin/maintenance.php">Maintenance</a>
                <a href="/admin/logout.php">Logout</a>
            </nav>
        </div>
    </div>
    
    <div class="container">
        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h2>Tenant Management</h2>
                <button class="btn" onclick="document.getElementById('addModal').classList.add('show')">+ Add Tenant</button>
            </div>
            <?php if ($success): ?><div class="alert-success"><?php echo $success; ?></div><?php endif; ?>
            <table>
                <thead>
                    <tr><th>Name</th><th>Email</th><th>Phone</th><th>Unit</th><th>Rent</th><th>Balance</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($tenants as $t): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($t['first_name'] . ' ' . $t['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($t['email']); ?></td>
                            <td><?php echo htmlspecialchars($t['phone']); ?></td>
                            <td><?php echo $t['unit_number']; ?></td>
                            <td><?php echo number_format($t['monthly_rent']); ?></td>
                            <td style="color:<?php echo $t['balance'] < 0 ? '#e74c3c' : '#27ae60'; ?>"><?php echo number_format($t['balance']); ?></td>
                            <td><?php echo ucfirst($t['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h2>Add New Tenant</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Phone *</label>
                        <input type="text" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label>Unit Number *</label>
                        <input type="text" name="unit_number" required>
                    </div>
                    <div class="form-group">
                        <label>Apartment ID</label>
                        <input type="number" name="apartment_id" value="1">
                    </div>
                    <div class="form-group">
                        <label>Monthly Rent *</label>
                        <input type="number" name="monthly_rent" required>
                    </div>
                    <div class="form-group">
                        <label>Security Deposit</label>
                        <input type="number" name="security_deposit" value="0">
                    </div>
                    <div class="form-group">
                        <label>Initial Balance</label>
                        <input type="number" name="balance" value="0">
                    </div>
                    <div class="form-group">
                        <label>Lease Start</label>
                        <input type="date" name="lease_start">
                    </div>
                    <div class="form-group">
                        <label>Lease End</label>
                        <input type="date" name="lease_end">
                    </div>
                </div>
                <div style="margin-top:20px;display:flex;gap:10px;">
                    <button type="submit" class="btn">Add Tenant</button>
                    <button type="button" class="btn" style="background:#999;" onclick="document.getElementById('addModal').classList.remove('show')">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        window.onclick = function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('show');
            }
        }
    </script>
</body>
</html>
