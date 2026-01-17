<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../core/Security.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Middleware.php';

// Require login and staff role
Middleware::requireRole('staff');
Security::setSecurityHeaders();

$user = Auth::getUser();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Staff - Enterprise Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .welcome-section {
            background: #ffffff;
            color: var(--text-main);
            padding: 32px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
            border: 1px solid var(--border-color);
            position: relative;
        }

        .welcome-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--success-color);
        }

        .welcome-section h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-section p {
            font-size: 15px;
            color: var(--text-muted);
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-top: 24px;
        }

        .action-btn {
            background: white;
            padding: 24px 16px;
            border-radius: 12px;
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            text-align: center;
            text-decoration: none;
            color: var(--text-main);
            transition: all 0.2s;
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .action-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .action-btn i {
            font-size: 24px;
            color: var(--primary-color);
            background: #eff6ff;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: all 0.2s;
        }

        .action-btn:hover i {
            background: var(--primary-color);
            color: white;
        }

        .action-btn h4 {
            font-size: 14px;
            font-weight: 600;
            margin: 0;
        }

        .announcement-box {
            margin-top: 32px;
            padding: 20px;
            background: #f8fafc;
            border-left: 4px solid var(--primary-color);
            border-radius: 8px;
            border-top: 1px solid var(--border-color);
            border-right: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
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
    </style>
</head>

<body>
    <div class="dashboard">
        <div class="dashboard-header">
            <div>
                <h1><i class="fa-solid fa-user-tie" style="color: var(--primary-color);"></i> Dashboard Staff</h1>
                <p>Portal Aktivitas Karyawan</p>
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

        <div class="welcome-section">
            <h2>Selamat Bekerja, <?php echo htmlspecialchars($user['name']); ?>!</h2>
            <p>Silakan gunakan menu di bawah untuk mengelola produktivitas dan administrasi Anda hari ini.</p>
        </div>

        <h2
            style="margin-bottom: 20px; color: var(--text-main); font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-bolt" style="color: var(--warning-color);"></i> Akses Cepat
        </h2>

        <div class="quick-actions">
            <a href="#" class="action-btn">
                <i class="fa-solid fa-list-check"></i>
                <h4>Tugas Saya</h4>
            </a>
            <a href="#" class="action-btn">
                <i class="fa-solid fa-calendar-check"></i>
                <h4>Presensi</h4>
            </a>
            <a href="#" class="action-btn">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <h4>Slip Gaji</h4>
            </a>
            <a href="#" class="action-btn">
                <i class="fa-solid fa-folder-open"></i>
                <h4>Dokumen</h4>
            </a>
            <a href="#" class="action-btn">
                <i class="fa-solid fa-umbrella-beach"></i>
                <h4>Pengajuan Cuti</h4>
            </a>
            <a href="#" class="action-btn">
                <i class="fa-solid fa-chart-line"></i>
                <h4>Performa</h4>
            </a>
        </div>

        <div class="announcement-box">
            <h3
                style="color: var(--text-main); font-size: 15px; font-weight: 700; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-bullhorn" style="color: var(--primary-color);"></i> Pengumuman Internal
            </h3>
            <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Sistem otentikasi baru telah diaktifkan.
                Pastikan data profil Anda selalu diperbarui untuk keamanan maksimal.</p>
        </div>

        <div class="alert alert-info" style="margin-top: 24px;">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                <strong>Informasi Akses:</strong> Anda berada dalam mode Staff. Akses ke area Administrasi dan
                Pergudangan dibatasi oleh kebijakan sistem.
            </div>
        </div>
    </div>

    <script>
        <?php if (!isset($_SESSION['welcome_shown'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Masuk',
                text: 'Selamat datang di portal staff.',
                timer: 2000,
                showConfirmButton: false,
                confirmButtonColor: '#2563eb'
            });
            <?php $_SESSION['welcome_shown'] = true; endif; ?>
    </script>
</body>

</html>