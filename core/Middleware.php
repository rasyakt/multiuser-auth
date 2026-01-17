<?php
require_once __DIR__ . '/Auth.php';

/**
 * Middleware Class
 * Guard untuk role-based access control
 */

class Middleware {
    
    /**
     * Check if user is authenticated
     */
    public static function requireAuth() {
        if (!Auth::isLoggedIn()) {
            header('Location: /multiuser-auth/index.php');
            exit();
        }
        
        // Check session timeout (30 menit inactivity)
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > 1800) {
            Auth::logout();
            header('Location: /multiuser-auth/index.php?timeout=1');
            exit();
        }
        
        $_SESSION['last_activity'] = time();
        
        // Session hijacking protection
        if (isset($_SESSION['ip_address']) && $_SESSION['ip_address'] !== Security::getClientIP()) {
            Auth::logout();
            header('Location: /multiuser-auth/index.php?security=1');
            exit();
        }
    }

    /**
     * Check role access
     */
    public static function requireRole($allowed_roles) {
        self::requireAuth();
        
        if (!is_array($allowed_roles)) {
            $allowed_roles = [$allowed_roles];
        }
        
        $user_role = Auth::getUserRole();
        
        if (!in_array($user_role, $allowed_roles)) {
            // Redirect ke dashboard sesuai role
            self::redirectToDashboard($user_role);
        }
    }

    /**
     * Redirect to correct dashboard
     */
    public static function redirectToDashboard($role = null) {
        if ($role === null) {
            $role = Auth::getUserRole();
        }
        
        $dashboards = [
            'admin' => '/multiuser-auth/dashboard/dashboard_admin.php',
            'warehouse' => '/multiuser-auth/dashboard/dashboard_warehouse.php',
            'staff' => '/multiuser-auth/dashboard/dashboard_staff.php'
        ];
        
        if (isset($dashboards[$role])) {
            header('Location: ' . $dashboards[$role]);
            exit();
        }
        
        header('Location: /multiuser-auth/index.php');
        exit();
    }

    /**
     * Redirect if already logged in
     */
    public static function redirectIfAuthenticated() {
        if (Auth::isLoggedIn()) {
            self::redirectToDashboard();
        }
    }
}