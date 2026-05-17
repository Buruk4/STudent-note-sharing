<?php
require_once __DIR__ . '/includes/functions.php';

$noteId = (int) ($_GET['id'] ?? 0);
$note = getNoteById($noteId);
if (!$note) { setFlash('error', 'Note not found.'); redirect(BASE_URL . '/notes.php'); }

// Handle download
if (isset($_GET['download'])) {
    $filePath = UPLOAD_DIR . basename($note['file_path']);
    if (file_exists($filePath)) {
        getDB()->prepare('UPDATE notes SET download_count = download_count + 1 WHERE id = ?')->execute([$noteId]);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($note['file_path']) . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    } else {
        setFlash('error', 'File not found on server.');
    }
}

// Handle comment POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $comment = trim($_POST['comment'] ?? '');
    if ($comment) {
        $stmt = getDB()->prepare('INSERT INTO comments (user_id, note_id, comment) VALUES (?, ?, ?)');
        $stmt->execute([currentUserId(), $noteId, $comment]);
        setFlash('success', 'Comment added!');
        redirect(BASE_URL . '/single-note.php?id=' . $noteId);
    }
}

// Fetch comments
$comments = getDB()->prepare('
    SELECT c.*, u.name AS author_name FROM comments c
    JOIN users u ON c.user_id = u.id WHERE c.note_id = ? ORDER BY c.created_at DESC
');
$comments->execute([$noteId]);
$comments = $comments->fetchAll();

$bookmarked = isLoggedIn() ? isBookmarked(currentUserId(), $noteId) : false;

$pageTitle = $note['title'];
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<meta name="base-url" content="<?= BASE_URL ?>">

<main class="section page-padding">
    <div class="container" style="max-width:800px;">
        <a href="<?= BASE_URL ?>/notes.php" class="text-muted" style="font-size:.875rem;">← Back to Notes</a>

        <div class="card mt-2" style="transform:none;">
            <span class="card__badge"><?= sanitize($note['department_name']) ?></span>
            <h1 style="font-size:1.75rem; margin:16px 0 8px;"><?= sanitize($note['title']) ?></h1>
            <div class="card__meta mb-2">
                <span>👤 <?= sanitize($note['author_name']) ?></span>
                <span>📅 <?= formatDate($note['created_at']) ?></span>
                <span>⬇ <?= $note['download_count'] ?> downloads</span>
            </div>

            <p style="color:var(--text-secondary); line-height:1.7; margin-bottom:24px;">
                <?= nl2br(sanitize($note['description'] ?? 'No description provided.')) ?>
            </p>

            <div class="flex gap-2" style="flex-wrap:wrap;">
                <a href="<?= BASE_URL ?>/single-note.php?id=<?= $noteId ?>&download=1" class="btn btn--primary">
                    <?= fileIcon($note['file_path']) ?> Download
                </a>
                <?php if (isLoggedIn()): ?>
                <button class="bookmark-btn <?= $bookmarked ? 'bookmarked' : '' ?>"
                        onclick="toggleBookmark(<?= $noteId ?>, this)">
                    <?= $bookmarked ? '★ Bookmarked' : '☆ Bookmark' ?>
                </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Comments -->
        <div class="mt-4">
            <h2 style="font-size:1.25rem; margin-bottom:20px;">
                Comments <span class="text-muted">(<?= count($comments) ?>)</span>
            </h2>

            <?php if (isLoggedIn()): ?>
            <form method="POST" style="margin-bottom:24px;">
                <div class="form-group">
                    <textarea name="comment" placeholder="Write a comment…" required rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn--primary btn--sm">Post Comment</button>
            </form>
            <?php else: ?>
            <p class="text-muted mb-2"><a href="<?= BASE_URL ?>/auth/login.php">Log in</a> to leave a comment.</p>
            <?php endif; ?>

            <?php if ($comments): ?>
                <?php foreach ($comments as $c): ?>
                <div class="comment">
                    <div class="comment__avatar"><?= strtoupper(substr($c['author_name'], 0, 1)) ?></div>
                    <div class="comment__body">
                        <div class="comment__header">
                            <span class="comment__name"><?= sanitize($c['author_name']) ?></span>
                            <span class="comment__time"><?= timeAgo($c['created_at']) ?></span>
                        </div>
                        <p class="comment__text"><?= nl2br(sanitize($c['comment'])) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No comments yet. Be the first!</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
$extraJS = 'ajax.js';
require_once __DIR__ . '/includes/footer.php';
?>
