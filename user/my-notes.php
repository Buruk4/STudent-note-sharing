<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$notes = getDB()->prepare('
    SELECT n.*, d.department_name FROM notes n
    JOIN departments d ON n.department_id = d.id
    WHERE n.user_id = ? ORDER BY n.created_at DESC
');
$notes->execute([currentUserId()]);
$notes = $notes->fetchAll();

$pageTitle = 'My Notes';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<meta name="base-url" content="<?= BASE_URL ?>">

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <div class="flex-between mb-4">
            <div><h1>My Notes</h1><p class="page-desc"><?= count($notes) ?> notes uploaded</p></div>
            <a href="<?= BASE_URL ?>/user/upload-note.php" class="btn btn--primary btn--sm">📤 Upload New</a>
        </div>

        <?php if ($notes): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Title</th><th>Department</th><th>Downloads</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($notes as $n): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>/single-note.php?id=<?= $n['id'] ?>"><?= sanitize($n['title']) ?></a></td>
                    <td><span class="card__badge"><?= sanitize($n['department_name']) ?></span></td>
                    <td><?= $n['download_count'] ?></td>
                    <td><?= formatDate($n['created_at']) ?></td>
                    <td class="table-actions">
                        <a href="<?= BASE_URL ?>/user/edit-note.php?id=<?= $n['id'] ?>" class="btn btn--outline btn--sm">Edit</a>
                        <button class="btn btn--danger btn--sm" onclick="deleteNote(<?= $n['id'] ?>, this)">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-state__icon">📝</div>
            <p>You haven't uploaded any notes yet.</p>
            <a href="<?= BASE_URL ?>/user/upload-note.php" class="btn btn--primary">Upload Your First Note</a>
        </div>
        <?php endif; ?>
    </main>
</div>

<?php
$extraJS = 'ajax.js';
require_once __DIR__ . '/../includes/footer.php';
?>
