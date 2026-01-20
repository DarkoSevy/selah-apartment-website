<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireAdminLogin();
$db = Database::getInstance();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $db->updateMaintenanceRequest($_POST['request_id'], [
        'status' => $_POST['status'],
        'admin_notes' => $_POST['admin_notes'],
        'resolved_at' => $_POST['status'] === 'completed' ? date('Y-m-d H:i:s') : null
    ]);
    $success = 'Request updated successfully!';
}

$requests = $db->getAllMaintenanceRequests();
$filter = $_GET['filter'] ?? 'all';
if ($filter !== 'all') {
    $requests = array_filter($requests, fn($r) => $r['status'] === $filter);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Maintenance Management</title>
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
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 8px; }
        .btn { padding: 8px 16px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .filter-buttons { display: flex; gap: 10px; margin-bottom: 20px; }
        .filter-buttons a { padding: 8px 16px; background: #f0f0f0; color: #333; text-decoration: none; border-radius: 5px; }
        .filter-buttons a.active { background: #667eea; color: white; }
        .request-item { padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px; margin-bottom: 20px; }
        .status-pending { color: #f39c12; }
        .status-in-progress { color: #3498db; }
        .status-completed { color: #27ae60; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal.show { display: flex; align-items: center; justify-content: center; }
        .modal-content { background: white; padding: 30px; border-radius: 12px; max-width: 600px; width: 90%; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h2><?php echo SITE_NAME; ?> - Admin</h2>
            <nav class="nav">
                <a href="/admin/dashboard.php">Dashboard</a>
                <a href="/admin/tenants.php">Tenants</a>
                <a href="/admin/payments.php">Payments</a>
                <a href="/admin/communications.php">Communications</a>
                <a href="/admin/maintenance.php" class="active">Maintenance</a>
                <a href="/admin/logout.php">Logout</a>
            </nav>
        </div>
    </div>
    
    <div class="container">
        <div class="card">
            <h2>Maintenance Requests</h2>
            <?php if ($success): ?><div class="alert-success"><?php echo $success; ?></div><?php endif; ?>
            
            <div class="filter-buttons">
                <a href="?filter=all" class="<?php echo $filter === 'all' ? 'active' : ''; ?>">All</a>
                <a href="?filter=pending" class="<?php echo $filter === 'pending' ? 'active' : ''; ?>">Pending</a>
                <a href="?filter=in-progress" class="<?php echo $filter === 'in-progress' ? 'active' : ''; ?>">In Progress</a>
                <a href="?filter=completed" class="<?php echo $filter === 'completed' ? 'active' : ''; ?>">Completed</a>
            </div>
            
            <?php foreach ($requests as $r): 
                $tenant = $db->getTenantById($r['tenant_id']);
            ?>
                <div class="request-item">
                    <div style="display:flex;justify-content:space-between;margin-bottom:15px;">
                        <div>
                            <h3 style="margin-bottom:5px;"><?php echo ucfirst($r['issue_type']); ?> - Unit <?php echo $r['unit_number']; ?></h3>
                            <small style="color:#999;"><?php echo $tenant ? htmlspecialchars($tenant['first_name'] . ' ' . $tenant['last_name']) : 'N/A'; ?> | <?php echo date('M d, Y', strtotime($r['created_at'])); ?></small>
                        </div>
                        <div>
                            <span class="status-<?php echo $r['status']; ?>" style="font-weight:bold;">
                                <?php echo ucfirst(str_replace('-', ' ', $r['status'])); ?>
                            </span>
                            <button class="btn" style="margin-left:10px;" onclick="openModal(<?php echo htmlspecialchars(json_encode($r)); ?>)">Update</button>
                        </div>
                    </div>
                    <p style="color:#666;margin-bottom:10px;"><?php echo htmlspecialchars($r['description']); ?></p>
                    <div style="background:#f8f9fa;padding:10px;border-radius:5px;font-size:13px;">
                        <strong>Priority:</strong> <?php echo ucfirst($r['priority']); ?>
                        <?php if ($r['admin_notes']): ?>
                            <br><strong>Admin Notes:</strong> <?php echo htmlspecialchars($r['admin_notes']); ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div id="updateModal" class="modal">
        <div class="modal-content">
            <h2>Update Request</h2>
            <form method="POST">
                <input type="hidden" name="request_id" id="request_id">
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" id="status" required>
                        <option value="pending">Pending</option>
                        <option value="in-progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Admin Notes</label>
                    <textarea name="admin_notes" id="admin_notes" rows="4"></textarea>
                </div>
                <div style="display:flex;gap:10px;">
                    <button type="submit" name="update" class="btn">Update</button>
                    <button type="button" class="btn" style="background:#999;" onclick="document.getElementById('updateModal').classList.remove('show')">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openModal(request) {
            document.getElementById('request_id').value = request.id;
            document.getElementById('status').value = request.status;
            document.getElementById('admin_notes').value = request.admin_notes || '';
            document.getElementById('updateModal').classList.add('show');
        }
        
        window.onclick = function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.remove('show');
            }
        }
    </script>
</body>
</html>
