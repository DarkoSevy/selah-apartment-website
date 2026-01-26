<?php
/**
 * Authentication System for Tenant & Admin Portals
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure config is loaded for database initialization
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/config.php';
}

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Tenant Authentication
    public function tenantLogin($email, $password) {
        $tenant = $this->db->getTenantByEmail($email);
        if (!$tenant) return ['success' => false, 'message' => 'Invalid credentials'];
        if (!password_verify($password, $tenant['password_hash'])) return ['success' => false, 'message' => 'Invalid credentials'];
        if ($tenant['status'] !== 'active') return ['success' => false, 'message' => 'Account inactive'];
        
        $_SESSION['tenant_id'] = $tenant['id'];
        $_SESSION['tenant_email'] = $tenant['email'];
        $_SESSION['tenant_name'] = $tenant['first_name'] . ' ' . $tenant['last_name'];
        $_SESSION['user_type'] = 'tenant';
        $_SESSION['login_time'] = time();
        
        return ['success' => true];
    }
    
    // Admin Authentication
    public function adminLogin($email, $password) {
        $admin = $this->db->getAdminByEmail($email);
        if (!$admin) return ['success' => false, 'message' => 'Invalid credentials'];
        if (!password_verify($password, $admin['password_hash'])) return ['success' => false, 'message' => 'Invalid credentials'];
        
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_name'] = $admin['full_name'];
        $_SESSION['user_type'] = 'admin';
        $_SESSION['login_time'] = time();
        
        return ['success' => true];
    }
    
    public function logout() {
        session_unset();
        session_destroy();
    }
    
    public function isTenantLoggedIn() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'tenant' && isset($_SESSION['tenant_id']);
    }
    
    public function isAdminLoggedIn() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin' && isset($_SESSION['admin_id']);
    }
    
    public function getCurrentTenant() {
        if (!$this->isTenantLoggedIn()) return null;
        return $this->db->getTenantById($_SESSION['tenant_id']);
    }
    
    public function requireTenantLogin() {
        if (!$this->isTenantLoggedIn()) {
            header('Location: /portal-login.php');
            exit;
        }
        if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > 3600)) {
            $this->logout();
            header('Location: /portal-login.php?timeout=1');
            exit;
        }
    }
    
    public function requireAdminLogin() {
        if (!$this->isAdminLoggedIn()) {
            header('Location: /portal-login.php');
            exit;
        }
        if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > 3600)) {
            $this->logout();
            header('Location: /portal-login.php?timeout=1');
            exit;
        }
    }
}
