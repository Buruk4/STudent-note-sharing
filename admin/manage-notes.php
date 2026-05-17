<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

if (isset($_GET['delete'])) {
    $delId = (int) $_GET['delete'];
    $n = getNoteById($delId);
    if ($n) {
        $f = UPLOAD_DIR . basename($n['file_path']);
        if (file_exists($f)) unlink($f);
        getDB()->prepare('DELETE FROM notes WHERE id = ?')->execute([$delId]);
        setFlash('success', 'Note deleted.');
    }
    redirect(BASE_URL . '/admin/manage-notes.php');
}

$notes = getDB()->query('
    SELECT n.*, u.name AS author_name, d.department_name
    FROM notes n JOIN users u ON n.user_id = u.id JOIN departments d ON n.department_id = d.id
    ORDER BY n.created_at DESC
')->fetchAll();

$pageTitle = 'Manage Notes';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <h1>Manage Notes</h1>
        <p class="page-desc"><?= count($notes) ?> notes on platform</p>

        <div class="table-wrap mt-3">
            <table>
                <thead><tr><th>Title</th><th>Author</th><th>Department</th><th>Downloads</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($notes as $n): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>/single-note.php?id=<?= $n['id'] ?>"><?= sanitize($n['title']) ?></a></td>
                    <td><?= sanitize($n['author_name']) ?></td>
                    <td><span class="card__badge"><?= sanitize($n['department_name']) ?></span></td>
                    <td><?= $n['download_count'] ?></td>
                    <td><?= formatDate($n['created_at']) ?></td>
                    <td class="table-actions">
                        <a href="?delete=<?= $n['id'] ?>" class="btn btn--danger btn--sm"
                           data-confirm="Delete this note?">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
