<?php
/**
 * Application Configuration
 */

// ── Database ────────────────────────────────────────────────
// Railway injects MYSQLHOST, MYSQLDATABASE, MYSQLUSER, MYSQLPASSWORD, MYSQLPORT
// Fall back to local defaults for development (WAMP / XAMPP)
define('DB_HOST',    getenv('MYSQLHOST')     ?: 'localhost');
define('DB_NAME',    getenv('MYSQLDATABASE') ?: 'student_notes');
define('DB_USER',    getenv('MYSQLUSER')     ?: 'root');
define('DB_PASS',    getenv('MYSQLPASSWORD') ?: 'root');
define('DB_PORT',    getenv('MYSQLPORT')     ?: '3306');
define('DB_CHARSET', 'utf8mb4');

// ── Base URL ────────────────────────────────────────────────
// On Railway / Docker the app sits at the web root ("/")
// Locally via WAMP it sits under a subdirectory
$isProduction = getenv('RAILWAY_ENVIRONMENT') || getenv('PORT');
$isBuiltIn    = php_sapi_name() === 'cli-server';
define('BASE_URL', ($isProduction || $isBuiltIn) ? '' : '/Student-note-sharing');

define('ROOT_PATH',  dirname(__DIR__));
define('UPLOAD_DIR', ROOT_PATH . '/assets/uploads/notes/');
define('UPLOAD_URL', BASE_URL . '/assets/uploads/notes/');

// ── Upload Rules ────────────────────────────────────────────
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10 MB
define('ALLOWED_TYPES', ['application/pdf','application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-powerpoint',
    'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'image/jpeg','image/png']);
define('ALLOWED_EXTENSIONS', ['pdf','doc','docx','ppt','pptx','jpg','jpeg','png']);

// ── Pagination ──────────────────────────────────────────────
define('NOTES_PER_PAGE', 12);

// ── Error Reporting (disable in production) ─────────────────
error_reporting(E_ALL);
ini_set('display_errors', 1);
