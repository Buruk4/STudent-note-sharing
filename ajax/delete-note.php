<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if (!isLoggedIn()) { echo json_encode(['success' => false, 'error' => 'Not logged in']); exit; }

$noteId = (int) ($_POST['note_id'] ?? 0);
$note   = getNoteById($noteId);

if (!$note) { echo json_encode(['success' => false, 'error' => 'Note not found']); exit; }

// Only owner or admin can delete
if ($note['user_id'] !== currentUserId() && !isAdmin()) {
    echo json_encode(['success' => false, 'error' => 'Permission denied']);
    exit;
}

$file = UPLOAD_DIR . basename($note['file_path']);
if (file_exists($file)) unlink($file);

getDB()->prepare('DELETE FROM notes WHERE id = ?')->execute([$noteId]);
echo json_encode(['success' => true]);
