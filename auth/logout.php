<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../core/Auth.php';

// Perform logout
Auth::logout();

// Redirect to home
header('Location: ../?logout=1');
exit();