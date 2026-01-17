<?php
    class Security {
        // Generate CSRF Tokem
        public static function generateCSRFToken() {
            if (empty($_SESSION['csrf_token'])) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
            return $_SESSION['csrf_token'];
        }

        // Verify CSRF Tokem
        public static function verifyCSRFToken($token) {
            if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
                return false;
            }
            return true;
        }

        // Sanitize Input (XSS Protection)
        public static function sanitize($data) {
            if (is_array($data)) {
                return array_map([self::class, 'sanitize'], $data);
            }
            return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
        }

        // Validate Email
        public static function validateEmail($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        }

        // Validate Password Strength
        // min 8 karakter, pokoknya harus ada huruf dan angka
        public static function validatePassword($password) {
            if (strlen($password) < 8) {
                return ['valid'=> false,'message'=> 'Password minimal 8 karakter'];
            }
            if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
                return ['valid'=> false,'message'=> 'Password harus mengandung huruf dan angka'];
            }
            return ['valid'=> true];
        }

        // Hash Password
        public static function hashPassword($password) {
            return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        }

        // Verify Password
        public static function verifyPassword($password, $hash) {
            return password_verify($password, $hash);
        }

        // Get Client IP Address
        public static function getClientIP() {
            $ip = $_SERVER['REMOTE_ADDR'];

            if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
                $ip = $_SERVER['HTTP_CLIENT_IP'];
            } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
            }
            return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
        }   

        // Get User Agent
        public static function getUserAgent() {
            return isset($_SERVER['HTTP_USER_AGENT']) ? 
            substr($_SERVER['HTTP_USER_AGENT'], 0, 255) : 'Unknown';
        }

        // Set Security Headers
        public static function setSecurityHeaders() {
            header('X-Frame-Option: DENY');
            header('X-Content-Type-Options: nosniff');
            header('X-XSS-Protection: 1; mode=block');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
        }

        // Generate Random Token
        public static function generateToken($length = 32) {
            return bin2hex(random_bytes($length));
        }
    }