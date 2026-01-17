<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../core/Security.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Middleware.php';

// Require login and warehouse role
Middleware::requireRole('warehouse');
Security::setSecurityHeaders();

$user = Auth::getUser();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warehouse - Inventory System</title>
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
            background: var(--primary-color);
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

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }

        .feature-card {
            background: white;
            padding: 32px 24px;
            border-radius: 12px;
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            text-align: center;
            transition: all 0.2s;
            border: 1px solid var(--border-color);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            border-color: var(--primary-color);
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            background: #f8fafc;
            color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
            transition: all 0.2s;
        }

        .feature-card:hover .feature-icon {
            background: var(--primary-color);
            color: white;
        }

        .feature-card h3 {
            color: var(--text-main);
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.6;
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
                <h1><i class="fa-solid fa-boxes-stacked" style="color: var(--primary-color);"></i> Dashboard Warehouse
                </h1>
                <p>Manajemen Stok & Inventaris</p>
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
            <h2>Selamat Datang, <?php echo htmlspecialchars($user['name']); ?>!</h2>
            <p>Akses kontrol logistik sedang aktif. Kelola pergerakan barang dengan presisi tinggi.</p>
        </div>

        <h2
            style="margin-bottom: 20px; color: var(--text-main); font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-screwdriver-wrench" style="color: var(--primary-color);"></i> Menu Operasional
        </h2>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-list-check"></i></div>
                <h3>Manajemen Inventaris</h3>
                <p>Kontrol data barang masuk, keluar, dan penyesuaian stok harian.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                <h3>Pelacakan Stok</h3>
                <p>Pantau posisi dan status ketersediaan barang secara real-time.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-file-contract"></i></div>
                <h3>Laporan Otomatis</h3>
                <p>Generasi laporan mutasi barang dan ringkasan stok gudang.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-bell"></i></div>
                <h3>Notifikasi Stok</h3>
                <p>Peringatan dini untuk item yang mencapai batas minimum aman.</p>
            </div>
        </div>

        <div class="alert alert-info" style="margin-top: 30px;">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                <strong>Pemberitahuan:</strong> Modul gudang ini hanya dapat diakses oleh personil logistik resmi untuk
                menjaga integritas data stok.
            </div>
        </div>
    </div>

    <script>
        <?php if (!isset($_SESSION['welcome_shown'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Otentikasi Berhasil',
                text: 'Selamat datang di area gudang.',
                timer: 2000,
                showConfirmButton: false,
                confirmButtonColor: '#2563eb'
            });
            <?php $_SESSION['welcome_shown'] = true; endif; ?>
    </script>
</body>

</html>