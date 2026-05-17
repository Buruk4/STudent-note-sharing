<?php
/**
 * Helper / Utility Functions
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/session.php';

// ── Sanitization ────────────────────────────────────────────
function sanitize(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

// ── Redirect ────────────────────────────────────────────────
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

// ── Auth Helpers ────────────────────────────────────────────
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
}

function currentUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

// ── User Lookup ─────────────────────────────────────────────
function getUser(int $id): ?array {
    $stmt = getDB()->prepare('SELECT id, name, email, role, created_at FROM users WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function getUserByEmail(string $email): ?array {
    $stmt = getDB()->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    return $stmt->fetch() ?: null;
}

// ── Department Helpers ──────────────────────────────────────
function getAllDepartments(): array {
    return getDB()->query('SELECT * FROM departments ORDER BY department_name')->fetchAll();
}

function getDepartmentName(int $id): string {
    $stmt = getDB()->prepare('SELECT department_name FROM departments WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ? $row['department_name'] : 'Unknown';
}

// ── File Upload ─────────────────────────────────────────────
function handleFileUpload(array $file): array {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'File upload failed. Error code: ' . $file['error']];
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'File exceeds maximum size of ' . (MAX_FILE_SIZE / 1024 / 1024) . ' MB.'];
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'error' => 'File type not allowed. Allowed: ' . implode(', ', ALLOWED_EXTENSIONS)];
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, ALLOWED_TYPES)) {
        return ['success' => false, 'error' => 'Invalid file MIME type.'];
    }

    // Create upload directory if missing
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $filename = uniqid('note_', true) . '.' . $ext;
    $dest     = UPLOAD_DIR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['success' => false, 'error' => 'Failed to save uploaded file.'];
    }

    return ['success' => true, 'filename' => $filename, 'path' => $dest];
}

// ── Pagination ──────────────────────────────────────────────
function paginate(int $totalItems, int $perPage, int $currentPage): array {
    $totalPages = max(1, (int) ceil($totalItems / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    return [
        'total'       => $totalItems,
        'per_page'    => $perPage,
        'current'     => $currentPage,
        'total_pages' => $totalPages,
        'offset'      => $offset,
    ];
}

// ── Date Formatting ─────────────────────────────────────────
function formatDate(string $datetime): string {
    return date('M j, Y', strtotime($datetime));
}

function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)    return 'just now';
    if ($diff < 3600)  return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 604800) return floor($diff / 86400) . 'd ago';
    return formatDate($datetime);
}

// ── Note Helpers ────────────────────────────────────────────
function getNoteById(int $id): ?array {
    $stmt = getDB()->prepare('
        SELECT n.*, u.name AS author_name, d.department_name
        FROM notes n
        JOIN users u ON n.user_id = u.id
        JOIN departments d ON n.department_id = d.id
        WHERE n.id = ?
    ');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function isBookmarked(int $userId, int $noteId): bool {
    $stmt = getDB()->prepare('SELECT id FROM bookmarks WHERE user_id = ? AND note_id = ?');
    $stmt->execute([$userId, $noteId]);
    return (bool) $stmt->fetch();
}

// ── Stats ───────────────────────────────────────────────────
function countRows(string $table): int {
    return (int) getDB()->query("SELECT COUNT(*) FROM $table")->fetchColumn();
}

function totalDownloads(): int {
    return (int) getDB()->query('SELECT COALESCE(SUM(download_count),0) FROM notes')->fetchColumn();
}

// ── File Extension Icon ─────────────────────────────────────
function fileIcon(string $path): string {
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $map = [
        'pdf'  => '📄', 'doc'  => '📝', 'docx' => '📝',
        'ppt'  => '📊', 'pptx' => '📊',
        'jpg'  => '🖼️', 'jpeg' => '🖼️', 'png'  => '🖼️',
    ];
    return $map[$ext] ?? '📁';
}
