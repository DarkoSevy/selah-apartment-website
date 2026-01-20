<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

$auth = new Auth();
$error = '';

// Check if already logged in
if ($auth->isTenantLoggedIn()) {
    header('Location: /tenant/dashboard.php');
    exit;
}
if ($auth->isAdminLoggedIn()) {
    header('Location: /admin/dashboard.php');
    exit;
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        // Try admin login first
        $result = $auth->adminLogin($email, $password);
        if ($result['success']) {
            header('Location: /admin/dashboard.php');
            exit;
        }
        
        // Try tenant login
        $result = $auth->tenantLogin($email, $password);
        if ($result['success']) {
            header('Location: /tenant/dashboard.php');
            exit;
        }
        
        $error = 'Invalid email or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Login - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); max-width: 450px; width: 90%; }
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header i { font-size: 60px; color: #667eea; margin-bottom: 15px; }
        .login-header h1 { font-size: 28px; color: #333; margin-bottom: 5px; }
        .login-header p { color: #666; font-size: 14px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #333; }
        .form-group input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 14px; transition: border 0.3s; }
        .form-group input:focus { outline: none; border-color: #667eea; }
        .btn { width: 100%; padding: 14px; background: #667eea; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.3s; }
        .btn:hover { background: #5568d3; }
        .alert { padding: 12px; background: #fee; color: #c00; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fcc; }
        .demo { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 25px; }
        .demo h4 { margin: 0 0 15px 0; color: #333; font-size: 14px; }
        .demo-item { margin-bottom: 12px; padding: 10px; background: white; border-radius: 5px; font-size: 13px; }
        .demo-item strong { color: #667eea; display: block; margin-bottom: 3px; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #667eea; text-decoration: none; font-size: 14px; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="login-header">
            <i class="fas fa-lock"></i>
            <h1>Portal Login</h1>
            <p>Access your account - Tenant or Admin</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email Address</label>
                <input type="email" name="email" required placeholder="your.email@example.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-key"></i> Password</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
        
        <div class="demo">
            <h4><i class="fas fa-info-circle"></i> Demo Accounts</h4>
            <div class="demo-item">
                <strong>Tenant Account</strong>
                Email: john.doe@email.com<br>
                Password: demo123
            </div>
            <div class="demo-item">
                <strong>Admin Account</strong>
                Email: admin@selahapartment.com<br>
                Password: admin123
            </div>
        </div>
        
        <a href="/index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Website
        </a>
    </div>
</body>
</html>
