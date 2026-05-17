<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');
if (strlen($q) < 2) { echo json_encode([]); exit; }

$like = "%$q%";
$stmt = getDB()->prepare('
    SELECT n.id, n.title, n.download_count, u.name AS author_name, d.department_name
    FROM notes n JOIN users u ON n.user_id = u.id JOIN departments d ON n.department_id = d.id
    WHERE n.title LIKE ? OR n.description LIKE ? OR d.department_name LIKE ?
    ORDER BY n.created_at DESC LIMIT 20
');
$stmt->execute([$like, $like, $like]);
echo json_encode($stmt->fetchAll());
