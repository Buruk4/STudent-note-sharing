<?php
require_once __DIR__ . '/includes/functions.php';
$q = sanitize($_GET['q'] ?? '');
$results = [];
if ($q) {
    $stmt = getDB()->prepare('
        SELECT n.*, u.name AS author_name, d.department_name
        FROM notes n JOIN users u ON n.user_id = u.id JOIN departments d ON n.department_id = d.id
        WHERE n.title LIKE ? OR n.description LIKE ? OR d.department_name LIKE ?
        ORDER BY n.created_at DESC LIMIT 50
    ');
    $like = "%$q%";
    $stmt->execute([$like, $like, $like]);
    $results = $stmt->fetchAll();
}
$pageTitle = 'Search Notes';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<meta name="base-url" content="<?= BASE_URL ?>">

<main class="section page-padding">
    <div class="container">
        <div class="section-title" style="text-align:left;">
            <h1>Search <span class="accent">Notes</span></h1>
        </div>

        <div class="search-bar mb-4">
            <input type="text" id="live-search-input" placeholder="Type to search notes…" value="<?= $q ?>">
            <button onclick="location.href='<?= BASE_URL ?>/search.php?q='+document.getElementById('live-search-input').value">Search</button>
        </div>

        <div id="search-results" class="note-grid">
            <?php if ($q && $results): ?>
                <?php foreach ($results as $note): ?>
                <div class="card">
                    <span class="card__badge"><?= sanitize($note['department_name']) ?></span>
                    <h3 class="card__title">
                        <a href="<?= BASE_URL ?>/single-note.php?id=<?= $note['id'] ?>"><?= sanitize($note['title']) ?></a>
                    </h3>
                    <div class="card__meta">
                        <span>👤 <?= sanitize($note['author_name']) ?></span>
                        <span>⬇ <?= $note['download_count'] ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php elseif ($q): ?>
                <div class="empty-state" style="grid-column:1/-1;">
                    <div class="empty-state__icon">🔍</div>
                    <p>No notes found for "<?= $q ?>".</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
$extraJS = 'search.js';
require_once __DIR__ . '/includes/footer.php';
?>
