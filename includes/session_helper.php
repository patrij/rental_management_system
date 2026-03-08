<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Validates CSRF token from POST request.
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Generates a CSRF token if not already set.
 */
function getCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Checks if the user is logged in as an admin.
 */
function checkAdminAccess() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: /sign_in.php");
        exit;
    }
}

/**
 * Checks if the user is logged in.
 */
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /sign_in.php");
        exit;
    }
}
