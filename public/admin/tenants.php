<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';

$auth = new Auth();
$auth->requireAdminLogin();
$db = Database::getInstance();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'adjust_balance') {
        $db->adjustTenantBalance($_POST['tenant_id'], $_POST['amount'], $_POST['type']);
        $success = 'Balance adjusted successfully!';
    } else {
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
        .btn { padding: 8px 16px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; }
        .btn:hover { background: #5568d3; }
        .btn-small { padding: 5px 10px; font-size: 13px; }
        .btn-secondary { background: #34495e; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal.show { display: flex; align-items: center; justify-content: center; }
        .modal-content { background: white; padding: 30px; border-radius: 12px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto; position: relative; }
        .close-modal { position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: #999; }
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
                <button class="btn" onclick="document.getElementById('addModal').classList.add('show')">
                    <i class="fas fa-plus"></i> Add Tenant
                </button>
            </div>
            <?php if ($success): ?><div class="alert-success"><?php echo $success; ?></div><?php endif; ?>
            <table>
                <thead>
                    <tr><th>Name</th><th>Unit</th><th>Rent</th><th>Balance</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($tenants as $t): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($t['first_name'] . ' ' . $t['last_name']); ?></strong><br>
                                <small style="color:#666;"><?php echo htmlspecialchars($t['email']); ?></small>
                            </td>
                            <td><?php echo $t['unit_number']; ?></td>
                            <td><?php echo number_format($t['monthly_rent']); ?></td>
                            <td style="color:<?php echo $t['balance'] < 0 ? '#e74c3c' : '#27ae60'; ?>">
                                <strong><?php echo number_format($t['balance']); ?> RWF</strong>
                            </td>
                            <td>
                                <span style="background:<?php echo $t['status'] === 'active' ? '#d4edda' : '#eee'; ?>;color:<?php echo $t['status'] === 'active' ? '#155724' : '#666'; ?>;padding:4px 10px;border-radius:20px;font-size:12px;">
                                    <?php echo ucfirst($t['status']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-small btn-secondary" onclick="openAdjustModal(<?php echo $t['id']; ?>, '<?php echo htmlspecialchars($t['first_name'] . ' ' . $t['last_name']); ?>', <?php echo $t['balance']; ?>)">
                                    <i class="fas fa-coins"></i> Adjust Balance
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add Tenant Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content" style="max-width: 800px;">
            <span class="close-modal" onclick="document.getElementById('addModal').classList.remove('show')">&times;</span>
            <h2 style="margin-bottom: 20px;">Add New Tenant</h2>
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

    <!-- Adjust Balance Modal -->
    <div id="adjustModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="document.getElementById('adjustModal').classList.remove('show')">&times;</span>
            <h2 style="margin-bottom: 10px;">Adjust Balance</h2>
            <p id="adjustTenantName" style="color:#666;margin-bottom:20px;"></p>
            
            <form method="POST">
                <input type="hidden" name="action" value="adjust_balance">
                <input type="hidden" name="tenant_id" id="adjust_tenant_id">
                
                <div class="form-group">
                    <label>Adjustment Type</label>
                    <select name="type" required>
                        <option value="add">Add to Balance (Charge/Penalty)</option>
                        <option value="subtract">Subtract from Balance (Credit/Payment)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Amount (RWF) *</label>
                    <input type="number" name="amount" required min="1">
                </div>
                
                <div class="form-group">
                    <label>Reason / Note</label>
                    <input type="text" name="reason" placeholder="e.g. Late fee, Manual correction">
                </div>
                
                <div style="margin-top:20px;display:flex;gap:10px;">
                    <button type="submit" class="btn">Apply Adjustment</button>
                    <button type="button" class="btn" style="background:#999;" onclick="document.getElementById('adjustModal').classList.remove('show')">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openAdjustModal(id, name, currentBalance) {
            document.getElementById('adjust_tenant_id').value = id;
            document.getElementById('adjustTenantName').textContent = 'Adjusting balance for: ' + name + ' (Current: ' + currentBalance.toLocaleString() + ' RWF)';
            document.getElementById('adjustModal').classList.add('show');
        }

        window.onclick = function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('show');
            }
        }
    </script>
    
    <script>
        window.onclick = function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('show');
            }
        }
    </script>
</body>
</html>
