<?php
require_once __DIR__ . '/includes/functions.php';

$deptFilter = (int) ($_GET['dept'] ?? 0);
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, (int) ($_GET['page'] ?? 1));

// Count
$where = $deptFilter ? 'WHERE n.department_id = ?' : '';
$countSQL = "SELECT COUNT(*) FROM notes n $where";
$countStmt = getDB()->prepare($countSQL);
$countStmt->execute($deptFilter ? [$deptFilter] : []);
$total = (int) $countStmt->fetchColumn();
$pg = paginate($total, NOTES_PER_PAGE, $page);

// Sort
$orderBy = match ($sort) {
    'downloads' => 'n.download_count DESC',
    'oldest'    => 'n.created_at ASC',
    default     => 'n.created_at DESC',
};

$sql = "SELECT n.*, u.name AS author_name, d.department_name
        FROM notes n JOIN users u ON n.user_id = u.id JOIN departments d ON n.department_id = d.id
        $where ORDER BY $orderBy LIMIT {$pg['per_page']} OFFSET {$pg['offset']}";
$stmt = getDB()->prepare($sql);
$stmt->execute($deptFilter ? [$deptFilter] : []);
$notes = $stmt->fetchAll();

$departments = getAllDepartments();
$pageTitle = 'Browse Notes';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="section page-padding">
    <div class="container">
        <div class="section-title" style="text-align:left;">
            <h1>Browse <span class="accent">Notes</span></h1>
            <p style="margin:0;"><?= number_format($total) ?> notes available</p>
        </div>

        <div class="filter-bar">
            <select onchange="location.href=this.value" id="dept-filter">
                <option value="<?= BASE_URL ?>/notes.php?sort=<?= $sort ?>">All Departments</option>
                <?php foreach ($departments as $d): ?>
                <option value="<?= BASE_URL ?>/notes.php?dept=<?= $d['id'] ?>&sort=<?= $sort ?>"
                    <?= $deptFilter == $d['id'] ? 'selected' : '' ?>>
                    <?= sanitize($d['department_name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
            <select onchange="location.href=this.value" id="sort-filter">
                <option value="<?= BASE_URL ?>/notes.php?dept=<?= $deptFilter ?>&sort=newest" <?= $sort==='newest'?'selected':'' ?>>Newest First</option>
                <option value="<?= BASE_URL ?>/notes.php?dept=<?= $deptFilter ?>&sort=oldest" <?= $sort==='oldest'?'selected':'' ?>>Oldest First</option>
                <option value="<?= BASE_URL ?>/notes.php?dept=<?= $deptFilter ?>&sort=downloads" <?= $sort==='downloads'?'selected':'' ?>>Most Downloaded</option>
            </select>
        </div>

        <?php if ($notes): ?>
        <div class="note-grid">
            <?php foreach ($notes as $note): ?>
            <div class="card">
                <span class="card__badge"><?= sanitize($note['department_name']) ?></span>
                <h3 class="card__title">
                    <a href="<?= BASE_URL ?>/single-note.php?id=<?= $note['id'] ?>"><?= sanitize($note['title']) ?></a>
                </h3>
                <p class="text-muted" style="font-size:.85rem;margin-top:6px;">
                    <?= sanitize(mb_strimwidth($note['description'] ?? '', 0, 100, '…')) ?>
                </p>
                <div class="card__meta">
                    <span>👤 <?= sanitize($note['author_name']) ?></span>
                    <span>⬇ <?= $note['download_count'] ?></span>
                    <span><?= timeAgo($note['created_at']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($pg['total_pages'] > 1): ?>
        <div class="pagination">
            <?php if ($pg['current'] > 1): ?>
                <a href="?dept=<?= $deptFilter ?>&sort=<?= $sort ?>&page=<?= $pg['current']-1 ?>">← Prev</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $pg['total_pages']; $i++): ?>
                <?php if ($i == $pg['current']): ?>
                    <span class="active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?dept=<?= $deptFilter ?>&sort=<?= $sort ?>&page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            <?php if ($pg['current'] < $pg['total_pages']): ?>
                <a href="?dept=<?= $deptFilter ?>&sort=<?= $sort ?>&page=<?= $pg['current']+1 ?>">Next →</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <div class="empty-state">
            <div class="empty-state__icon">📭</div>
            <p>No notes found. Try a different filter.</p>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
