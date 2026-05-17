<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$totalUsers  = countRows('users');
$totalNotes  = countRows('notes');
$totalComments = countRows('comments');
$totalDL     = totalDownloads();

$recentNotes = getDB()->query('
    SELECT n.title, u.name AS author_name, n.created_at
    FROM notes n JOIN users u ON n.user_id = u.id
    ORDER BY n.created_at DESC LIMIT 5
')->fetchAll();

$recentUsers = getDB()->query('SELECT name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5')->fetchAll();

$pageTitle = 'Admin Dashboard';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <h1>Admin Overview</h1>
        <p class="page-desc">Platform statistics at a glance</p>

        <div class="stat-grid">
            <div class="stat-card"><div class="stat-card__icon">👥</div><div class="stat-card__number"><?= $totalUsers ?></div><div class="stat-card__label">Users</div></div>
            <div class="stat-card"><div class="stat-card__icon">📝</div><div class="stat-card__number"><?= $totalNotes ?></div><div class="stat-card__label">Notes</div></div>
            <div class="stat-card"><div class="stat-card__icon">💬</div><div class="stat-card__number"><?= $totalComments ?></div><div class="stat-card__label">Comments</div></div>
            <div class="stat-card"><div class="stat-card__icon">⬇️</div><div class="stat-card__number"><?= number_format($totalDL) ?></div><div class="stat-card__label">Downloads</div></div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
            <div>
                <h3 class="mb-2">Recent Notes</h3>
                <div class="table-wrap">
                    <table><thead><tr><th>Title</th><th>Author</th><th>Date</th></tr></thead><tbody>
                    <?php foreach ($recentNotes as $n): ?>
                    <tr><td><?= sanitize($n['title']) ?></td><td><?= sanitize($n['author_name']) ?></td><td><?= timeAgo($n['created_at']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody></table>
                </div>
            </div>
            <div>
                <h3 class="mb-2">Recent Users</h3>
                <div class="table-wrap">
                    <table><thead><tr><th>Name</th><th>Role</th><th>Joined</th></tr></thead><tbody>
                    <?php foreach ($recentUsers as $u): ?>
                    <tr><td><?= sanitize($u['name']) ?></td><td><span class="badge badge--<?= $u['role'] ?>"><?= $u['role'] ?></span></td><td><?= timeAgo($u['created_at']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody></table>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
