<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireTenantLogin();
$db = Database::getInstance();
$lang = $_GET['lang'] ?? 'en';
$_SESSION['lang'] = $lang;
$comms = $db->getCommunications();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Communications</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f5f7fa; }
        .header { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 15px 0; margin-bottom: 30px; }
        .container { max-width: 900px; margin: 0 auto; padding: 0 20px; }
        .header .container { max-width: 1200px; display: flex; justify-content: space-between; align-items: center; }
        .nav { display: flex; gap: 20px; }
        .nav a { color: #333; text-decoration: none; }
        .lang-switch { text-align: right; margin-bottom: 20px; }
        .lang-switch a { padding: 8px 15px; margin: 0 5px; border: 1px solid #ddd; background: white; text-decoration: none; color: #333; border-radius: 5px; }
        .lang-switch a.active { background: #667eea; color: white; border-color: #667eea; }
        .comm-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; border-left: 4px solid #667eea; }
        .comm-card.urgent { border-left-color: #e74c3c; background: #fff5f5; }
        .comm-title { font-size: 20px; font-weight: 600; margin-bottom: 10px; }
        .urgent-badge { background: #e74c3c; color: white; padding: 4px 10px; border-radius: 12px; font-size: 11px; margin-left: 10px; }
        .comm-footer { margin-top: 15px; padding-top: 15px; border-top: 1px solid #f0f0f0; color: #666; font-size: 14px; }
        .back { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h2><?php echo SITE_NAME; ?></h2>
            <nav class="nav">
                <a href="/tenant/dashboard.php">Dashboard</a>
                <a href="/tenant/payments.php">Payments</a>
                <a href="/tenant/communications.php"><strong>Messages</strong></a>
                <a href="/tenant/maintenance.php">Maintenance</a>
                <a href="/tenant/documents.php">Documents</a>
                <a href="/tenant/profile.php">Profile</a>
                <a href="/tenant/logout.php">Logout</a>
            </nav>
        </div>
    </div>
    <div class="container">
        <a href="/tenant/dashboard.php" class="back">← Back</a>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1>Communications</h1>
            <div class="lang-switch">
                <a href="?lang=en" class="<?php echo $lang === 'en' ? 'active' : ''; ?>">EN</a>
                <a href="?lang=rw" class="<?php echo $lang === 'rw' ? 'active' : ''; ?>">RW</a>
                <a href="?lang=fr" class="<?php echo $lang === 'fr' ? 'active' : ''; ?>">FR</a>
            </div>
        </div>
        <?php foreach ($comms as $c): ?>
            <div class="comm-card <?php echo $c['is_urgent'] ? 'urgent' : ''; ?>">
                <div class="comm-title">
                    <?php echo htmlspecialchars($c['title_' . $lang] ?? $c['title']); ?>
                    <?php if ($c['is_urgent']): ?><span class="urgent-badge">URGENT</span><?php endif; ?>
                </div>
                <div><?php echo nl2br(htmlspecialchars($c['message_' . $lang] ?? $c['message'])); ?></div>
                <div class="comm-footer">
                    <i class="fas fa-calendar"></i> <?php echo date('F d, Y - g:i A', strtotime($c['created_at'])); ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
