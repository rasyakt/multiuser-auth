<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Security.php';

/**
 * Authentication Class
 * Handle login, register, session management
 */

class Auth {
    private $db;
    private $conn;
    
    // Login attempt settings
    private $max_attempts = 5;
    private $lockout_time = 900; // 15 menit
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Register User
     */
    public function register($name, $email, $password, $role) {
        // Validasi input
        $name = Security::sanitize($name);
        $email = Security::sanitize($email);
        
        if (!Security::validateEmail($email)) {
            return ['success' => false, 'message' => 'Email tidak valid'];
        }

        $passwordCheck = Security::validatePassword($password);
        if (!$passwordCheck['valid']) {
            return ['success' => false, 'message' => $passwordCheck['message']];
        }

        // Check email exists
        if ($this->emailExists($email)) {
            return ['success' => false, 'message' => 'Email sudah terdaftar'];
        }

        // Hash password
        $hashed_password = Security::hashPassword($password);

        try {
            $query = "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)";
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':role', $role);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Registrasi berhasil!'];
            }
        } catch (PDOException $e) {
            error_log("Register Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }

        return ['success' => false, 'message' => 'Registrasi gagal'];
    }

    /**
     * Login User
     */
    public function login($email, $password, $role, $remember = false) {
        $email = Security::sanitize($email);
        
        // Check if account is locked
        if ($this->isAccountLocked($email)) {
            $this->logLoginAttempt($email, null, 'failed', 'Account terkunci');
            return ['success' => false, 'message' => 'Akun terkunci. Coba lagi dalam 15 menit'];
        }

        try {
            $query = "SELECT * FROM users WHERE email = :email AND role = :role LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':role', $role);
            $stmt->execute();

            $user = $stmt->fetch();

            if ($user) {
                // Verify password
                if (Security::verifyPassword($password, $user['password'])) {
                    // Reset login attempts
                    $this->resetLoginAttempts($email);
                    
                    // Create session
                    $this->createSession($user, $remember);
                    
                    // Log success
                    $this->logLoginAttempt($email, $user['id'], 'success', 'Login berhasil');
                    
                    return ['success' => true, 'role' => $user['role']];
                } else {
                    // Increment failed attempts
                    $this->incrementLoginAttempts($email);
                    $this->logLoginAttempt($email, $user['id'], 'failed', 'Password salah');
                    return ['success' => false, 'message' => 'Email atau password salah'];
                }
            } else {
                $this->logLoginAttempt($email, null, 'failed', 'User tidak ditemukan');
                return ['success' => false, 'message' => 'Email atau password salah'];
            }
        } catch (PDOException $e) {
            error_log("Login Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }

    /**
     * Login dengan Google
     */
    public function loginWithGoogle($google_id, $email, $name, $picture) {
        try {
            // Check if user exists
            $query = "SELECT * FROM users WHERE google_id = :google_id OR email = :email LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':google_id', $google_id);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            $user = $stmt->fetch();

            if ($user) {
                // Update google_id if not set
                if (empty($user['google_id'])) {
                    $updateQuery = "UPDATE users SET google_id = :google_id, profile_picture = :picture WHERE id = :id";
                    $updateStmt = $this->conn->prepare($updateQuery);
                    $updateStmt->bindParam(':google_id', $google_id);
                    $updateStmt->bindParam(':picture', $picture);
                    $updateStmt->bindParam(':id', $user['id']);
                    $updateStmt->execute();
                }

                $this->createSession($user, false);
                $this->logLoginAttempt($email, $user['id'], 'success', 'Login Google berhasil', 'google');
                
                return ['success' => true, 'role' => $user['role'], 'registered' => true];
            } else {
                // User belum terdaftar
                return [
                    'success' => false, 
                    'registered' => false,
                    'data' => [
                        'google_id' => $google_id,
                        'email' => $email,
                        'name' => $name,
                        'picture' => $picture
                    ]
                ];
            }
        } catch (PDOException $e) {
            error_log("Google Login Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }

    /**
     * Create Session
     */
    private function createSession($user, $remember = false) {
        // Regenerate session ID (prevent session fixation)
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['logged_in'] = true;
        $_SESSION['last_activity'] = time();
        $_SESSION['ip_address'] = Security::getClientIP();
        $_SESSION['user_agent'] = Security::getUserAgent();

        // Remember me cookie (optional)
        if ($remember) {
            $token = Security::generateToken(64);
            $expires = time() + (30 * 24 * 60 * 60); // 30 hari
            
            setcookie('remember_token', $token, $expires, '/', '', true, true);
            
            // Save to database
            $this->saveRememberToken($user['id'], $token, $expires);
        }
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Get current user role
     */
    public static function getUserRole() {
        return $_SESSION['user_role'] ?? null;
    }

    /**
     * Get current user data
     */
    public static function getUser() {
        if (!self::isLoggedIn()) return null;
        
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role']
        ];
    }

    /**
     * Logout
     */
    public static function logout() {
        // Remove remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/', '', true, true);
        }

        // Destroy session
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }

    /**
     * Check email exists
     */
    private function emailExists($email) {
        $query = "SELECT id FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Check if account is locked
     */
    private function isAccountLocked($email) {
        $query = "SELECT login_attempts, last_login_attempt FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch();
        
        if ($user && $user['login_attempts'] >= $this->max_attempts) {
            $lockout_end = strtotime($user['last_login_attempt']) + $this->lockout_time;
            if (time() < $lockout_end) {
                return true;
            } else {
                // Reset attempts after lockout time
                $this->resetLoginAttempts($email);
            }
        }
        
        return false;
    }

    /**
     * Increment login attempts
     */
    private function incrementLoginAttempts($email) {
        $query = "UPDATE users SET login_attempts = login_attempts + 1, last_login_attempt = NOW() WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
    }

    /**
     * Reset login attempts
     */
    private function resetLoginAttempts($email) {
        $query = "UPDATE users SET login_attempts = 0, last_login_attempt = NULL WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
    }

    /**
     * Log login attempt
     */
    private function logLoginAttempt($email, $user_id, $status, $message, $method = 'normal') {
        $query = "INSERT INTO login_logs (user_id, email, role, status, ip_address, user_agent, login_method, message) 
                  VALUES (:user_id, :email, :role, :status, :ip, :user_agent, :method, :message)";
        
        $stmt = $this->conn->prepare($query);
        
        $role = null;
        if ($user_id) {
            $userQuery = "SELECT role FROM users WHERE id = :id";
            $userStmt = $this->conn->prepare($userQuery);
            $userStmt->bindParam(':id', $user_id);
            $userStmt->execute();
            $userData = $userStmt->fetch();
            $role = $userData['role'] ?? null;
        }
        
        $ip = Security::getClientIP();
        $user_agent = Security::getUserAgent();
        
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':ip', $ip);
        $stmt->bindParam(':user_agent', $user_agent);
        $stmt->bindParam(':method', $method);
        $stmt->bindParam(':message', $message);
        
        $stmt->execute();
    }

    /**
     * Save remember token
     */
    private function saveRememberToken($user_id, $token, $expires) {
        $query = "INSERT INTO user_sessions (user_id, session_token, ip_address, user_agent, expires_at) 
                  VALUES (:user_id, :token, :ip, :user_agent, FROM_UNIXTIME(:expires))";
        
        $stmt = $this->conn->prepare($query);
        $ip = Security::getClientIP();
        $user_agent = Security::getUserAgent();
        
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':ip', $ip);
        $stmt->bindParam(':user_agent', $user_agent);
        $stmt->bindParam(':expires', $expires);
        
        $stmt->execute();
    }
}