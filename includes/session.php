<?php
/**
 * Session Management
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

/**
 * Require the user to be logged in; redirect otherwise.
 */
function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        setFlash('error', 'Please log in to access that page.');
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

/**
 * Require admin role; redirect otherwise.
 */
function requireAdmin(): void {
    requireLogin();
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        setFlash('error', 'You do not have permission to access that page.');
        header('Location: ' . BASE_URL . '/user/dashboard.php');
        exit;
    }
}

/**
 * Set a flash message to display on the next page load.
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Retrieve and clear the flash message.
 */
function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
