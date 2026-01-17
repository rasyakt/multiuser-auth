<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../core/Security.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../core/LogManager.php';

// Require admin role
Middleware::requireRole('admin');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../dashboard/dashboard_admin.php');
    exit();
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
    die('CSRF token validation failed');
}

$action = $_POST['action'] ?? '';
$logManager = new LogManager();
$success = false;
$message = '';

switch ($action) {
    case 'delete_single':
        $id = $_POST['log_id'] ?? null;
        if ($id && $logManager->deleteById($id)) {
            $success = true;
            $message = 'Log berhasil dihapus';
        } else {
            $message = 'Gagal menghapus log';
        }
        break;

    case 'delete_selected':
        $ids = $_POST['log_ids'] ?? [];
        if (!empty($ids) && $logManager->deleteSelected($ids)) {
            $success = true;
            $message = count($ids) . ' log berhasil dihapus';
        } else {
            $message = 'Gagal menghapus log terpilih';
        }
        break;

    case 'clear_all':
        if ($logManager->deleteAll()) {
            $success = true;
            $message = 'Semua riwayat log berhasil dibersihkan';
        } else {
            $message = 'Gagal membersihkan riwayat log';
        }
        break;

    default:
        $message = 'Aksi tidak valid';
}

header('Location: ../dashboard/dashboard_admin.php?' . ($success ? 'success_log=' : 'error_log=') . urlencode($message));
exit();
