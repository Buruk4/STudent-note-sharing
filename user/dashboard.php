<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$userId = currentUserId();
$myNotes = getDB()->prepare('SELECT COUNT(*) FROM notes WHERE user_id = ?');
$myNotes->execute([$userId]);
$totalMyNotes = (int) $myNotes->fetchColumn();

$myDL = getDB()->prepare('SELECT COALESCE(SUM(download_count),0) FROM notes WHERE user_id = ?');
$myDL->execute([$userId]);
$totalMyDL = (int) $myDL->fetchColumn();

$myBM = getDB()->prepare('SELECT COUNT(*) FROM bookmarks WHERE user_id = ?');
$myBM->execute([$userId]);
$totalMyBM = (int) $myBM->fetchColumn();

$recentNotes = getDB()->prepare('
    SELECT n.*, d.department_name FROM notes n
    JOIN departments d ON n.department_id = d.id
    WHERE n.user_id = ? ORDER BY n.created_at DESC LIMIT 5
');
$recentNotes->execute([$userId]);
$recentNotes = $recentNotes->fetchAll();

$pageTitle = 'Dashboard';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <h1>Dashboard</h1>
        <p class="page-desc">Welcome back, <?= sanitize($_SESSION['user_name']) ?>!</p>

        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-card__icon">📝</div>
                <div class="stat-card__number"><?= $totalMyNotes ?></div>
                <div class="stat-card__label">My Notes</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon">⬇️</div>
                <div class="stat-card__number"><?= number_format($totalMyDL) ?></div>
                <div class="stat-card__label">Total Downloads</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon">🔖</div>
                <div class="stat-card__number"><?= $totalMyBM ?></div>
                <div class="stat-card__label">Bookmarks</div>
            </div>
        </div>

        <div class="quick-actions">
            <a href="<?= BASE_URL ?>/user/upload-note.php" class="btn btn--primary">📤 Upload Note</a>
            <a href="<?= BASE_URL ?>/user/my-notes.php" class="btn btn--outline">📋 My Notes</a>
            <a href="<?= BASE_URL ?>/user/bookmarks.php" class="btn btn--outline">🔖 Bookmarks</a>
        </div>

        <h3 class="mb-2">Recent Uploads</h3>
        <?php if ($recentNotes): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Title</th><th>Department</th><th>Downloads</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($recentNotes as $n): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>/single-note.php?id=<?= $n['id'] ?>"><?= sanitize($n['title']) ?></a></td>
                    <td><?= sanitize($n['department_name']) ?></td>
                    <td><?= $n['download_count'] ?></td>
                    <td><?= formatDate($n['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state"><div class="empty-state__icon">📭</div><p>No notes uploaded yet.</p></div>
        <?php endif; ?>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
