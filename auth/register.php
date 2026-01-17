<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../core/Security.php';
require_once __DIR__ . '/../core/Middleware.php';

Middleware::redirectIfAuthenticated();
Security::setSecurityHeaders();
$csrf_token = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Multi User System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="login-box">
        <div class="login-header">
            <h2><i class="fa-solid fa-user-plus"></i> Registrasi Akun</h2>
            <p>Buat akun baru untuk akses sistem operasional</p>
        </div>

        <form id="registerForm" method="POST" action="process_register.php">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Misal: Ahmad Dahlan"
                    required>
                <span class="error-message" id="name-error"></span>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="ahmad@perusahaan.com"
                    required>
                <span class="error-message" id="email-error"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                    placeholder="Minimal 8 karakter (huruf & angka)" required>
                <span class="error-message" id="password-error"></span>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                    placeholder="Ulangi password" required>
                <span class="error-message" id="confirm-error"></span>
            </div>

            <input type="hidden" name="role" value="staff">
            <div class="form-group">
                <label>Level Akses</label>
                <div class="role-badge staff" style="display: inline-block; padding: 8px 16px; border-radius: 8px;">
                    <i class="fa-solid fa-user-tie"></i> Regular Staff
                </div>
                <p style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">
                    * Akun baru otomatis terdaftar sebagai Staff.
                </p>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 8px;">Daftar Akun Baru</button>
        </form>

        <div class="text-center">
            <p>Sudah memiliki akun? <a href="../">Login di sini</a></p>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', function (e) {
            let isValid = true;

            // Get form elements
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            const role = document.getElementById('role');

            // Reset errors
            [name, email, password, confirmPassword].forEach(el => {
                el.classList.remove('error');
            });

            ['name-error', 'email-error', 'password-error', 'confirm-error'].forEach(id => {
                document.getElementById(id).classList.remove('show');
            });

            // Validate name
            if (!name.value || name.value.length < 3) {
                name.classList.add('error');
                document.getElementById('name-error').textContent = 'Nama minimal 3 karakter';
                document.getElementById('name-error').classList.add('show');
                isValid = false;
            }

            // Validate email
            if (!email.value || !validateEmail(email.value)) {
                email.classList.add('error');
                document.getElementById('email-error').textContent = 'Email tidak valid';
                document.getElementById('email-error').classList.add('show');
                isValid = false;
            }

            // Validate password
            if (!password.value || password.value.length < 8) {
                password.classList.add('error');
                document.getElementById('password-error').textContent = 'Password minimal 8 karakter';
                document.getElementById('password-error').classList.add('show');
                isValid = false;
            } else if (!validatePassword(password.value)) {
                password.classList.add('error');
                document.getElementById('password-error').textContent = 'Password harus mengandung huruf dan angka';
                document.getElementById('password-error').classList.add('show');
                isValid = false;
            }

            // Validate confirm password
            if (password.value !== confirmPassword.value) {
                confirmPassword.classList.add('error');
                document.getElementById('confirm-error').textContent = 'Password tidak sama';
                document.getElementById('confirm-error').classList.add('show');
                isValid = false;
            }

            // Validate role
            if (!role.value) {
                role.classList.add('error');
                document.getElementById('role-error').textContent = 'Pilih role terlebih dahulu';
                document.getElementById('role-error').classList.add('show');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        function validateEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function validatePassword(password) {
            return /[A-Za-z]/.test(password) && /[0-9]/.test(password);
        }

        // Check for messages
        const urlParams = new URLSearchParams(window.location.search);

        if (urlParams.get('success') === '1') {
            Swal.fire({
                icon: 'success',
                title: 'Registrasi Berhasil!',
                text: 'Silakan login dengan akun Anda',
                confirmButtonText: 'Login Sekarang'
            }).then(() => {
                window.location.href = '../index.php';
            });
        }

        if (urlParams.get('error')) {
            Swal.fire({
                icon: 'error',
                title: 'Registrasi Gagal',
                text: decodeURIComponent(urlParams.get('error'))
            });
        }
    </script>
</body>

</html>