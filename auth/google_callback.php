<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/google_oauth.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Security.php';

// Check if this is initial request (no code)
if (!isset($_GET['code'])) {
    $role = $_GET['role'] ?? null;
    $loginUrl = getGoogleLoginUrl($role);
    header('Location: ' . $loginUrl);
    exit();
}

// Handle callback with authorization code
if (isset($_GET['code'])) {
    try {
        // Exchange code for access token
        $token_data = getGoogleAccessToken($_GET['code']);
        
        if (!isset($token_data['access_token'])) {
            throw new Exception('Failed to get access token');
        }
        
        // Get user info
        $user_info = getGoogleUserInfo($token_data['access_token']);
        
        if (!isset($user_info['email'])) {
            throw new Exception('Failed to get user info');
        }
        
        // Extract user data
        $google_id = $user_info['id'];
        $email = $user_info['email'];
        $name = $user_info['name'] ?? $user_info['email'];
        $picture = $user_info['picture'] ?? null;
        
        // Get role from state
        $role = null;
        if (isset($_GET['state'])) {
            $state = json_decode(base64_decode($_GET['state']), true);
            $role = $state['role'] ?? null;
        }
        
        // Attempt login
        $auth = new Auth();
        $result = $auth->loginWithGoogle($google_id, $email, $name, $picture);
        
        if ($result['success']) {
            // User exists, redirect to dashboard
            $dashboards = [
                'admin' => '/multiuser-auth/dashboard/dashboard_admin.php',
                'warehouse' => '/multiuser-auth/dashboard/dashboard_warehouse.php',
                'staff' => '/multiuser-auth/dashboard/dashboard_staff.php'
            ];
            
            if (isset($dashboards[$result['role']])) {
                header('Location: ' . $dashboards[$result['role']]);
                exit();
            }
        } else if (!$result['registered']) {
            // User doesn't exist, redirect to registration
            $_SESSION['google_temp'] = [
                'google_id' => $google_id,
                'email' => $email,
                'name' => $name,
                'picture' => $picture,
                'role' => $role
            ];
            
            header('Location: register.php?google=1');
            exit();
        } else {
            throw new Exception($result['message'] ?? 'Login failed');
        }
        
    } catch (Exception $e) {
        error_log('Google OAuth Error: ' . $e->getMessage());
        
        $error = urlencode('Google login failed: ' . $e->getMessage());
        header('Location: ../index.php?error=' . $error);
        exit();
    }
} else {
    header('Location: ../index.php');
    exit();
}