<?php
/**
 * Session Configuration
 * Secure session settings
 */

// Prevent session fixation
ini_set('session.use_strict_mode', 1);

// Use cookies only (not URL)
ini_set('session.use_only_cookies', 1);

// HTTP only cookies (prevent XSS)
ini_set('session.cookie_httponly', 1);

// Secure cookies (HTTPS only - set to 0 for localhost)
ini_set('session.cookie_secure', 0); // Set to 1 di production (HTTPS)

// SameSite attribute
ini_set('session.cookie_samesite', 'Strict');

// Session lifetime (2 hours)
ini_set('session.gc_maxlifetime', 7200);

// Cookie lifetime (browser session)
ini_set('session.cookie_lifetime', 0);

// Session name
session_name('MULTIUSER_SESSION');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Regenerate session ID periodically
if (!isset($_SESSION['created'])) {
    $_SESSION['created'] = time();
} else if (time() - $_SESSION['created'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['created'] = time();
}