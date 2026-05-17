<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

// Notes per department
$deptStats = getDB()->query('
    SELECT d.department_name, COUNT(n.id) AS note_count
    FROM departments d LEFT JOIN notes n ON d.id = n.department_id
    GROUP BY d.id ORDER BY note_count DESC
')->fetchAll();
$maxNotes = max(array_column($deptStats, 'note_count') ?: [1]);

// Top downloaded
$topNotes = getDB()->query('
    SELECT n.title, n.download_count, u.name AS author_name
    FROM notes n JOIN users u ON n.user_id = u.id
    ORDER BY n.download_count DESC LIMIT 10
')->fetchAll();

// Most active users
$activeUsers = getDB()->query('
    SELECT u.name, COUNT(n.id) AS upload_count
    FROM users u JOIN notes n ON u.id = n.user_id
    GROUP BY u.id ORDER BY upload_count DESC LIMIT 10
')->fetchAll();

$pageTitle = 'Reports';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <h1>Reports & Statistics</h1>
        <p class="page-desc">Platform analytics overview</p>

        <h3 class="mb-2 mt-3">Notes per Department</h3>
        <div class="card" style="transform:none;">
            <div class="bar-chart">
                <?php foreach ($deptStats as $d): ?>
                <div class="bar-chart__row">
                    <div class="bar-chart__label"><?= sanitize($d['department_name']) ?></div>
                    <div class="bar-chart__track">
                        <div class="bar-chart__fill" style="width:<?= $maxNotes ? round($d['note_count']/$maxNotes*100) : 0 ?>%">
                            <?= $d['note_count'] ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:32px;">
            <div>
                <h3 class="mb-2">Top Downloaded Notes</h3>
                <div class="table-wrap">
                    <table><thead><tr><th>Title</th><th>Author</th><th>Downloads</th></tr></thead><tbody>
                    <?php foreach ($topNotes as $n): ?>
                    <tr><td><?= sanitize($n['title']) ?></td><td><?= sanitize($n['author_name']) ?></td><td><?= $n['download_count'] ?></td></tr>
                    <?php endforeach; ?>
                    <?php if (!$topNotes): ?><tr><td colspan="3" class="text-muted">No data yet.</td></tr><?php endif; ?>
                    </tbody></table>
                </div>
            </div>
            <div>
                <h3 class="mb-2">Most Active Users</h3>
                <div class="table-wrap">
                    <table><thead><tr><th>User</th><th>Uploads</th></tr></thead><tbody>
                    <?php foreach ($activeUsers as $u): ?>
                    <tr><td><?= sanitize($u['name']) ?></td><td><?= $u['upload_count'] ?></td></tr>
                    <?php endforeach; ?>
                    <?php if (!$activeUsers): ?><tr><td colspan="2" class="text-muted">No data yet.</td></tr><?php endif; ?>
                    </tbody></table>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
