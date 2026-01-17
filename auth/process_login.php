<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../core/Security.php';
require_once __DIR__ . '/../core/Auth.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
    die('CSRF token validation failed');
}

// Sanitize inputs
$email = Security::sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = Security::sanitize($_POST['role'] ?? '');
$remember = isset($_POST['remember']) && $_POST['remember'] == '1';

// Validate inputs
if (empty($email) || empty($password) || empty($role)) {
    redirectWithError($role, 'Semua field harus diisi');
}

if (!Security::validateEmail($email)) {
    redirectWithError($role, 'Email tidak valid');
}

// Attempt login
$auth = new Auth();
$result = $auth->login($email, $password, $role, $remember);

if ($result['success']) {
    // Redirect to appropriate dashboard
    $dashboards = [
        'admin' => '/multiuser-auth/dashboard/dashboard_admin.php',
        'warehouse' => '/multiuser-auth/dashboard/dashboard_warehouse.php',
        'staff' => '/multiuser-auth/dashboard/dashboard_staff.php'
    ];

    if (isset($dashboards[$result['role']])) {
        header('Location: ' . $dashboards[$result['role']]);
        exit();
    }
} else {
    redirectWithError($role, $result['message']);
}

function redirectWithError($role, $message)
{
    $loginPages = [
        'admin' => '/multiuser-auth/admin',
        'warehouse' => '/multiuser-auth/warehouse',
        'staff' => '/multiuser-auth/'
    ];

    $redirectUrl = $loginPages[$role] ?? '/multiuser-auth/';
    header('Location: ' . $redirectUrl . '?error=' . urlencode($message));
    exit();
}
