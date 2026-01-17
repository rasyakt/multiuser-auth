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
    <title>Login Warehouse - Multi User System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="login-box">
        <div class="login-header">
            <h2><i class="fa-solid fa-boxes-stacked"></i> Login Warehouse</h2>
            <p>Sistem Multi-User Authentication</p>
            <span class="role-badge warehouse">Warehouse Staff</span>
        </div>

        <form id="loginForm" method="POST" action="auth/process_login.php">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <input type="hidden" name="role" value="warehouse">

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="warehouse@example.com"
                    required>
                <span class="error-message" id="email-error"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                    placeholder="Masukkan password" required>
                <span class="error-message" id="password-error"></span>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember">Remember Me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <div class="divider">
            <span>Atau</span>
        </div>

        <button onclick="loginWithGoogle()" class="btn btn-google">
            <img src="https://www.google.com/favicon.ico" alt="Google">
            Login dengan Google
        </button>

        <div class="text-center">
            <p>Belum punya akun? <a href="auth/register.php">Daftar disini</a></p>
            <p><a href="./">← Kembali ke halaman utama</a></p>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            let isValid = true;
            const email = document.getElementById('email');
            const password = document.getElementById('password');

            email.classList.remove('error');
            password.classList.remove('error');
            document.getElementById('email-error').classList.remove('show');
            document.getElementById('password-error').classList.remove('show');

            if (!email.value || !validateEmail(email.value)) {
                email.classList.add('error');
                document.getElementById('email-error').textContent = 'Email tidak valid';
                document.getElementById('email-error').classList.add('show');
                isValid = false;
            }

            if (!password.value || password.value.length < 8) {
                password.classList.add('error');
                document.getElementById('password-error').textContent = 'Password minimal 8 karakter';
                document.getElementById('password-error').classList.add('show');
                isValid = false;
            }

            if (!isValid) e.preventDefault();
        });

        function validateEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function loginWithGoogle() {
            window.location.href = 'auth/google_callback.php?role=warehouse';
        }

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('error')) {
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: decodeURIComponent(urlParams.get('error'))
            });
        }
    </script>
</body>

</html>