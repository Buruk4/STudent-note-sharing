<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if (!isLoggedIn()) { echo json_encode(['success' => false, 'error' => 'Not logged in']); exit; }

$noteId = (int) ($_POST['note_id'] ?? 0);
if (!$noteId) { echo json_encode(['success' => false, 'error' => 'Invalid note']); exit; }

$userId = currentUserId();
$existing = getDB()->prepare('SELECT id FROM bookmarks WHERE user_id = ? AND note_id = ?');
$existing->execute([$userId, $noteId]);

if ($existing->fetch()) {
    getDB()->prepare('DELETE FROM bookmarks WHERE user_id = ? AND note_id = ?')->execute([$userId, $noteId]);
    echo json_encode(['success' => true, 'bookmarked' => false]);
} else {
    getDB()->prepare('INSERT INTO bookmarks (user_id, note_id) VALUES (?, ?)')->execute([$userId, $noteId]);
    echo json_encode(['success' => true, 'bookmarked' => true]);
}
