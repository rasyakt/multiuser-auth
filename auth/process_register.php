<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../core/Security.php';
require_once __DIR__ . '/../core/Auth.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit();
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
    die('CSRF token validation failed');
}

// Sanitize inputs
$name = Security::sanitize($_POST['name'] ?? '');
$email = Security::sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$role = Security::sanitize($_POST['role'] ?? '');

// Validate inputs
if (empty($name) || empty($email) || empty($password) || empty($role)) {
    redirectWithError('Semua field harus diisi');
}

if (strlen($name) < 3) {
    redirectWithError('Nama minimal 3 karakter');
}

if (!Security::validateEmail($email)) {
    redirectWithError('Email tidak valid');
}

if ($password !== $confirm_password) {
    redirectWithError('Password tidak sama');
}

$passwordCheck = Security::validatePassword($password);
if (!$passwordCheck['valid']) {
    redirectWithError($passwordCheck['message']);
}

if ($role !== 'staff') {
    redirectWithError('Pendaftaran role administratif tidak diizinkan melalui jalur publik');
}

// Attempt registration
$auth = new Auth();
$result = $auth->register($name, $email, $password, $role);

if ($result['success']) {
    header('Location: register.php?success=1');
    exit();
} else {
    redirectWithError($result['message']);
}

function redirectWithError($message)
{
    header('Location: register.php?error=' . urlencode($message));
    exit();
}