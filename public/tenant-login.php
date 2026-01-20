<?php
// Redirect to unified portal login
header('Location: /portal-login.php');
exit;
?>
if ($auth->isTenantLoggedIn()) {
    header('Location: /tenant/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $auth->tenantLogin($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($result['success']) {
        header('Location: /tenant/dashboard.php');
        exit;
    }
    $error = $result['message'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Login</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: 'Segoe UI', Tahoma, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); max-width: 400px; width: 90%; }
        .login-box h1 { margin: 0 0 10px; color: #333; }
        .login-box p { color: #666; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 14px; }
        .btn { width: 100%; padding: 14px; background: #667eea; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; }
        .btn:hover { background: #5568d3; }
        .alert { padding: 12px; background: #fee; color: #c00; border-radius: 8px; margin-bottom: 20px; }
        .demo { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 20px; font-size: 13px; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1><i class="fas fa-user-circle"></i> Tenant Portal</h1>
        <p>Access your account information</p>
        
        <?php if ($error): ?>
            <div class="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        
        <div class="demo">
            <strong>Demo:</strong> john.doe@email.com / demo123
        </div>
        
        <a href="/index.php" class="back-link">← Back to Website</a>
    </div>
</body>
</html>
