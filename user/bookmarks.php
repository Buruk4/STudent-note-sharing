<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$bookmarks = getDB()->prepare('
    SELECT n.*, u.name AS author_name, d.department_name
    FROM bookmarks b
    JOIN notes n ON b.note_id = n.id
    JOIN users u ON n.user_id = u.id
    JOIN departments d ON n.department_id = d.id
    WHERE b.user_id = ? ORDER BY b.id DESC
');
$bookmarks->execute([currentUserId()]);
$bookmarks = $bookmarks->fetchAll();

$pageTitle = 'Bookmarks';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<meta name="base-url" content="<?= BASE_URL ?>">

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <h1>Bookmarks</h1>
        <p class="page-desc"><?= count($bookmarks) ?> saved notes</p>

        <?php if ($bookmarks): ?>
        <div class="note-grid mt-3">
            <?php foreach ($bookmarks as $note): ?>
            <div class="card">
                <span class="card__badge"><?= sanitize($note['department_name']) ?></span>
                <h3 class="card__title">
                    <a href="<?= BASE_URL ?>/single-note.php?id=<?= $note['id'] ?>"><?= sanitize($note['title']) ?></a>
                </h3>
                <div class="card__meta">
                    <span>👤 <?= sanitize($note['author_name']) ?></span>
                    <span>⬇ <?= $note['download_count'] ?></span>
                </div>
                <button class="bookmark-btn bookmarked mt-2" onclick="toggleBookmark(<?= $note['id'] ?>, this)" style="width:100%;">
                    ★ Bookmarked
                </button>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-state__icon">🔖</div>
            <p>No bookmarked notes yet. Browse and save notes you like!</p>
            <a href="<?= BASE_URL ?>/notes.php" class="btn btn--primary">Browse Notes</a>
        </div>
        <?php endif; ?>
    </main>
</div>

<?php
$extraJS = 'ajax.js';
require_once __DIR__ . '/../includes/footer.php';
?>
