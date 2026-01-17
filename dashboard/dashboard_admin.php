<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Security.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Middleware.php';

// Require login and admin role
Middleware::requireRole('admin');
Security::setSecurityHeaders();

$user = Auth::getUser();

// Get login logs for admin
$database = new Database();
$conn = $database->getConnection();

$query = "SELECT ll.*, u.name as user_name 
          FROM login_logs ll 
          LEFT JOIN users u ON ll.user_id = u.id 
          ORDER BY ll.created_at DESC 
          LIMIT 20";
$stmt = $conn->prepare($query);
$stmt->execute();
$loginLogs = $stmt->fetchAll();

// Get user statistics
$statsQuery = "SELECT 
                COUNT(*) as total_users,
                SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin_count,
                SUM(CASE WHEN role = 'warehouse' THEN 1 ELSE 0 END) as warehouse_count,
                SUM(CASE WHEN role = 'staff' THEN 1 ELSE 0 END) as staff_count
               FROM users";
$statsStmt = $conn->prepare($statsQuery);
$statsStmt->execute();
$stats = $statsStmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Enterprise System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #ffffff;
            color: var(--text-main);
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary-color);
        }

        .stat-card h3 {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.025em;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-main);
        }

        .log-table-container {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            overflow: hidden;
            margin-top: 20px;
        }

        .log-table {
            width: 100%;
            border-collapse: collapse;
        }

        .log-table th {
            background: #f8fafc;
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: var(--text-muted);
            font-size: 12px;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border-color);
        }

        .log-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 13px;
            color: var(--text-main);
        }

        .log-table tr:last-child td {
            border-bottom: none;
        }

        .log-table tr:hover {
            background: #f1f5f9;
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-success {
            background: #dcfce7;
            color: #166534;
        }

        .status-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-logout {
            background: #ffffff;
            color: #ef4444;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s;
            border: 1px solid #fee2e2;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background: #fef2f2;
            border-color: #fecaca;
        }

        /* Log Actions */
        .log-actions {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
        }

        .btn-action {
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-delete-selected {
            background: #fff;
            color: #ef4444;
            border-color: #fee2e2;
        }

        .btn-delete-selected:hover:not(:disabled) {
            background: #fef2f2;
            border-color: #fecaca;
        }

        .btn-delete-selected:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-clear-all {
            background: #ef4444;
            color: white;
        }

        .btn-clear-all:hover {
            background: #dc2626;
        }

        .btn-icon-delete {
            color: #94a3b8;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            transition: all 0.2s;
        }

        .btn-icon-delete:hover {
            color: #ef4444;
            background: #fee2e2;
        }
    </style>
</head>

<body>
    <div class="dashboard">
        <div class="dashboard-header">
            <div>
                <h1><i class="fa-solid fa-gauge-high" style="color: var(--primary-color);"></i> Dashboard Admin</h1>
                <p>Otoritas: <strong>Sistem Administrator</strong></p>
            </div>
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <a href="../auth/logout.php" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3><i class="fa-solid fa-users"></i> Total Users</h3>
                <div class="number"><?php echo $stats['total_users']; ?></div>
            </div>
            <div class="stat-card">
                <h3><i class="fa-solid fa-user-shield"></i> Admin</h3>
                <div class="number"><?php echo $stats['admin_count']; ?></div>
            </div>
            <div class="stat-card">
                <h3><i class="fa-solid fa-warehouse"></i> Warehouse</h3>
                <div class="number"><?php echo $stats['warehouse_count']; ?></div>
            </div>
            <div class="stat-card">
                <h3><i class="fa-solid fa-user-tie"></i> Staff</h3>
                <div class="number"><?php echo $stats['staff_count']; ?></div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px;">
            <h2
                style="margin: 0; color: var(--text-main); font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary-color);"></i> Log Aktivitas Login
            </h2>

            <div class="log-actions">
                <button type="button" class="btn-action btn-delete-selected" id="btnDeleteSelected" disabled
                    onclick="confirmDeleteSelected()">
                    <i class="fa-solid fa-trash-can"></i> Hapus Terpilih
                </button>
                <form action="../auth/process_log_action.php" method="POST" id="clearAllForm" style="display:inline;">
                    <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                    <input type="hidden" name="action" value="clear_all">
                    <button type="button" class="btn-action btn-clear-all" onclick="confirmClearAll()">
                        <i class="fa-solid fa-broom"></i> Bersihkan Log
                    </button>
                </form>
            </div>
        </div>

        <div class="log-table-container scrollable-x">
            <table class="log-table">
                <thead>
                    <tr>
                        <th style="width: 40px; text-align: center;">
                            <input type="checkbox" id="selectAll" onclick="toggleSelectAll()">
                        </th>
                        <th>Waktu</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Metode</th>
                        <th>IP Address</th>
                        <th style="width: 40px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <form id="bulkDeleteForm" action="../auth/process_log_action.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                        <input type="hidden" name="action" value="delete_selected">
                        <?php foreach ($loginLogs as $log): ?>
                            <tr>
                                <td style="text-align: center;">
                                    <input type="checkbox" name="log_ids[]" value="<?php echo $log['id']; ?>"
                                        class="log-checkbox" onclick="toggleDeleteButton()">
                                </td>
                                <td style="white-space: nowrap;">
                                    <?php echo date('d/m/Y H:i', strtotime($log['created_at'])); ?>
                                </td>
                                <td style="font-weight: 500;"><?php echo htmlspecialchars($log['user_name'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($log['email']); ?></td>
                                <td>
                                    <?php if ($log['role']): ?>
                                        <span class="role-badge <?php echo $log['role']; ?>">
                                            <?php echo htmlspecialchars($log['role']); ?>
                                        </span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $log['status']; ?>">
                                        <i
                                            class="fa-solid <?php echo $log['status'] === 'success' ? 'fa-check' : 'fa-xmark'; ?>"></i>
                                        <?php echo $log['status']; ?>
                                    </span>
                                </td>
                                <td style="color: var(--text-muted); font-size: 11px; font-weight: 600;">
                                    <i
                                        class="fa-solid <?php echo $log['login_method'] === 'google' ? 'fa-brands fa-google' : 'fa-key'; ?>"></i>
                                    <?php echo strtoupper($log['login_method']); ?>
                                </td>
                                <td style="font-family: monospace; color: var(--text-muted);">
                                    <?php echo htmlspecialchars($log['ip_address']); ?>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-icon-delete"
                                        onclick="confirmDelete(<?php echo $log['id']; ?>)">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </form>

                    <!-- Individual delete form (hidden) -->
                    <form id="deleteSingleForm" action="../auth/process_log_action.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                        <input type="hidden" name="action" value="delete_single">
                        <input type="hidden" name="log_id" id="delete_log_id">
                    </form>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        <?php if (!isset($_SESSION['welcome_shown'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Akses Diberikan',
                text: 'Selamat datang di konsol administrasi.',
                timer: 2000,
                showConfirmButton: false,
                confirmButtonColor: '#2563eb'
            });
            <?php $_SESSION['welcome_shown'] = true; endif; ?>

        // Log actions
        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.getElementsByClassName('log-checkbox');
            for (let checkbox of checkboxes) {
                checkbox.checked = selectAll.checked;
            }
            toggleDeleteButton();
        }

        function toggleDeleteButton() {
            const checkboxes = document.getElementsByClassName('log-checkbox');
            const btnDelete = document.getElementById('btnDeleteSelected');
            let checked = false;
            for (let checkbox of checkboxes) {
                if (checkbox.checked) {
                    checked = true;
                    break;
                }
            }
            btnDelete.disabled = !checked;
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Log?',
                text: "Data log ini akan dihapus secara permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete_log_id').value = id;
                    document.getElementById('deleteSingleForm').submit();
                }
            });
        }

        function confirmDeleteSelected() {
            Swal.fire({
                title: 'Hapus Terpilih?',
                text: "Hapus semua log yang telah dicentang?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('bulkDeleteForm').submit();
                }
            });
        }

        function confirmClearAll() {
            Swal.fire({
                title: 'Bersihkan Semua Log?',
                text: "Semua riwayat aktivitas login akan dihapus permanen. Tindakan ini tidak dapat dibatalkan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Bersihkan Semua!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('clearAllForm').submit();
                }
            });
        }

        // Show toast for feedback
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success_log')) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: urlParams.get('success_log'),
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        } else if (urlParams.has('error_log')) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: urlParams.get('error_log'),
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        }
    </script>
</body>

</html>