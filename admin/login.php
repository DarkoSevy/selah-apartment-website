<?php
/**
 * Admin Login Page
 */
require_once dirname(__DIR__) . '/includes/config.php';

// Redirect if already logged in
if (is_admin_logged_in()) {
    redirect('/admin/index.php');
}

$error = '';
$login_attempts_key = 'login_attempts_' . get_client_ip();

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? clean_input($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $csrf_token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    
    // Verify CSRF token
    if (!verify_csrf_token($csrf_token)) {
        $error = 'Invalid security token. Please try again.';
    }
    // Check rate limiting
    elseif (!check_rate_limit($login_attempts_key, MAX_LOGIN_ATTEMPTS, LOGIN_TIMEOUT)) {
        $error = 'Too many failed login attempts. Please try again in 15 minutes.';
        log_activity("Multiple failed login attempts from " . get_client_ip(), 'WARNING');
    }
    // Validate input
    elseif (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    }
    else {
        try {
            // Get user from database
            $db->prepare("SELECT * FROM admin_users WHERE username = :username AND is_active = 1 LIMIT 1");
            $db->bind(':username', $username);
            $user = $db->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Successful login
                session_regenerate_id(true);
                $_SESSION[ADMIN_SESSION_NAME] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_email'] = $user['email'];
                $_SESSION['last_activity'] = time();
                
                // Update last login
                $db->update('admin_users', 
                    ['last_login' => date('Y-m-d H:i:s')], 
                    ['id' => $user['id']]
                );
                
                // Clear login attempts
                unset($_SESSION[$login_attempts_key]);
                
                // Log activity
                log_activity("Admin login: {$username}");
                
                // Redirect to dashboard
                redirect('/admin/index.php');
            } else {
                $error = 'Invalid username or password.';
                log_activity("Failed login attempt for username: {$username}", 'WARNING');
            }
        } catch (Exception $e) {
            $error = 'An error occurred. Please try again.';
            log_activity("Login error: " . $e->getMessage(), 'ERROR');
        }
    }
}

// Check if timeout parameter is set
if (isset($_GET['timeout'])) {
    $error = 'Your session has expired. Please login again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--dark-bg) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        
        .login-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 50px 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .login-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .login-icon {
            font-size: 4rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 30px;
        }
        
        .login-footer a {
            color: var(--secondary-color);
            text-decoration: none;
        }
        
        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h1>Admin Login</h1>
                <p style="color: var(--text-light);"><?php echo SITE_NAME; ?></p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <div style="position: relative;">
                        <i class="fas fa-user" style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--text-light);"></i>
                        <input type="text" 
                               name="username" 
                               class="form-input" 
                               style="padding-left: 45px;"
                               placeholder="Enter your username"
                               required
                               autofocus
                               autocomplete="username">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div style="position: relative;">
                        <i class="fas fa-lock" style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--text-light);"></i>
                        <input type="password" 
                               name="password" 
                               class="form-input" 
                               style="padding-left: 45px;"
                               placeholder="Enter your password"
                               required
                               autocomplete="current-password">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <div class="login-footer">
                <a href="/">
                    <i class="fas fa-arrow-left"></i> Back to Website
                </a>
            </div>
        </div>
        
        <p style="text-align: center; color: rgba(255, 255, 255, 0.8); margin-top: 20px;">
            &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.
        </p>
    </div>
</body>
</html>
