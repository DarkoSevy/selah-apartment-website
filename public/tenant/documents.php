<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireTenantLogin();
$db = Database::getInstance();
$tenant = $auth->getCurrentTenant();
$documents = $db->getDocumentsByTenant($tenant['id']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Documents</title>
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
        .doc-item { display: flex; justify-content: space-between; align-items: center; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px; margin-bottom: 15px; transition: all 0.3s; }
        .doc-item:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }
        .doc-icon { font-size: 40px; color: #667eea; margin-right: 20px; }
        .doc-info { flex: 1; }
        .doc-title { font-size: 18px; font-weight: 600; margin-bottom: 5px; }
        .doc-meta { color: #666; font-size: 13px; }
        .btn { padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; display: inline-flex; align-items: center; gap: 8px; }
        .btn:hover { background: #5568d3; }
        .back { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; }
        .empty { text-align: center; padding: 40px; color: #999; }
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
                <a href="/tenant/documents.php"><strong>Documents</strong></a>
                <a href="/tenant/logout.php">Logout</a>
            </nav>
        </div>
    </div>
    
    <div class="container">
        <a href="/tenant/dashboard.php" class="back">← Back to Dashboard</a>
        
        <div class="card">
            <h2><i class="fas fa-file-alt"></i> My Documents</h2>
            <p style="color:#666;margin:10px 0 30px;">Download your lease agreements and payment receipts</p>
            
            <?php if (empty($documents)): ?>
                <div class="empty">
                    <i class="fas fa-folder-open" style="font-size:60px;color:#ddd;margin-bottom:15px;"></i>
                    <p>No documents available</p>
                </div>
            <?php else: ?>
                <?php foreach ($documents as $doc): ?>
                    <div class="doc-item">
                        <i class="fas <?php echo $doc['type'] === 'lease' ? 'fa-file-contract' : 'fa-receipt'; ?> doc-icon"></i>
                        <div class="doc-info">
                            <div class="doc-title"><?php echo htmlspecialchars($doc['title']); ?></div>
                            <div class="doc-meta">
                                <?php echo htmlspecialchars($doc['description']); ?> •
                                <?php echo number_format($doc['file_size'] / 1024, 0); ?> KB •
                                Uploaded: <?php echo date('M d, Y', strtotime($doc['created_at'])); ?>
                            </div>
                        </div>
                        <a href="/tenant/download.php?id=<?php echo $doc['id']; ?>" class="btn">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <div style="background:#f8f9fa;padding:20px;border-radius:8px;margin-top:30px;">
                <h4 style="margin-bottom:10px;"><i class="fas fa-info-circle"></i> Document Information</h4>
                <ul style="margin-left:20px;color:#666;font-size:14px;line-height:1.8;">
                    <li>Lease agreements are available for your review and records</li>
                    <li>Payment receipts are generated automatically after each payment</li>
                    <li>All documents are in PDF format</li>
                    <li>Keep these documents for your personal records</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
