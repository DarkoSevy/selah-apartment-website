<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireAdminLogin();
$db = Database::getInstance();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $db->addCommunication([
        'title' => $_POST['title'],
        'title_en' => $_POST['title_en'],
        'title_rw' => $_POST['title_rw'],
        'title_fr' => $_POST['title_fr'],
        'message' => $_POST['message'],
        'message_en' => $_POST['message_en'],
        'message_rw' => $_POST['message_rw'],
        'message_fr' => $_POST['message_fr'],
        'category' => $_POST['category'],
        'target_tenants' => 'all',
        'is_urgent' => isset($_POST['is_urgent']) ? 1 : 0
    ]);
    $success = 'Announcement created successfully!';
}

if (isset($_GET['delete'])) {
    $db->deleteCommunication($_GET['delete']);
    $success = 'Announcement deleted!';
}

$comms = $db->getCommunications();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Communications Management</title>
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
        .form-group textarea { min-height: 80px; }
        .btn { padding: 8px 16px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .comm-item { padding: 15px; border: 1px solid #e0e0e0; border-radius: 8px; margin-bottom: 15px; }
        .urgent { background: #fff5f5; border-left: 4px solid #e74c3c; }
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
                <a href="/admin/payments.php">Payments</a>
                <a href="/admin/communications.php" class="active">Communications</a>
                <a href="/admin/maintenance.php">Maintenance</a>
                <a href="/admin/logout.php">Logout</a>
            </nav>
        </div>
    </div>
    
    <div class="container">
        <div class="grid">
            <div class="card">
                <h2>Create Announcement</h2>
                <?php if ($success): ?><div class="alert-success"><?php echo $success; ?></div><?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Title (EN) *</label>
                        <input type="text" name="title_en" required>
                    </div>
                    <div class="form-group">
                        <label>Title (RW)</label>
                        <input type="text" name="title_rw">
                    </div>
                    <div class="form-group">
                        <label>Title (FR)</label>
                        <input type="text" name="title_fr">
                    </div>
                    <input type="hidden" name="title" value="<?php echo $_POST['title_en'] ?? ''; ?>">
                    
                    <div class="form-group">
                        <label>Message (EN) *</label>
                        <textarea name="message_en" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Message (RW)</label>
                        <textarea name="message_rw"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Message (FR)</label>
                        <textarea name="message_fr"></textarea>
                    </div>
                    <input type="hidden" name="message" value="<?php echo $_POST['message_en'] ?? ''; ?>">
                    
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            <option value="general">General</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="billing">Billing</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:10px;">
                            <input type="checkbox" name="is_urgent" value="1">
                            Mark as Urgent
                        </label>
                    </div>
                    
                    <button type="submit" name="add" class="btn">Create Announcement</button>
                </form>
            </div>
            
            <div class="card">
                <h2>All Announcements</h2>
                <?php foreach ($comms as $c): ?>
                    <div class="comm-item <?php echo $c['is_urgent'] ? 'urgent' : ''; ?>">
                        <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                            <strong><?php echo htmlspecialchars($c['title']); ?></strong>
                            <a href="?delete=<?php echo $c['id']; ?>" style="color:#e74c3c;text-decoration:none;" onclick="return confirm('Delete this announcement?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                        <p style="color:#666;font-size:14px;margin-bottom:10px;"><?php echo htmlspecialchars(substr($c['message'], 0, 100)); ?>...</p>
                        <small style="color:#999;"><?php echo date('M d, Y', strtotime($c['created_at'])); ?> | <?php echo ucfirst($c['category']); ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>
