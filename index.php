<?php
require_once __DIR__ . '/includes/functions.php';

// Fetch latest notes
$latestNotes = getDB()->query('
    SELECT n.*, u.name AS author_name, d.department_name
    FROM notes n JOIN users u ON n.user_id = u.id JOIN departments d ON n.department_id = d.id
    ORDER BY n.created_at DESC LIMIT 8
')->fetchAll();

// Departments with count
$departments = getDB()->query('
    SELECT d.*, COUNT(n.id) AS note_count
    FROM departments d LEFT JOIN notes n ON d.id = n.department_id
    GROUP BY d.id ORDER BY d.department_name
')->fetchAll();

$totalNotes = countRows('notes');
$totalUsers = countRows('users');
$totalDL    = totalDownloads();

$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<meta name="base-url" content="<?= BASE_URL ?>">

<!-- Hero -->
<section class="hero">
    <div class="container hero__content">
        <h1>Share Knowledge,<br><span class="gradient-text">Ace Together</span></h1>
        <p>Upload, discover, and download academic notes from students across every department. Learning made collaborative.</p>
        <div class="hero__actions">
            <a href="<?= BASE_URL ?>/notes.php" class="btn btn--primary btn--lg">Browse Notes</a>
            <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn--outline btn--lg">Get Started</a>
        </div>

        <!-- Search -->
        <div class="search-bar mt-4" style="margin-top:40px;">
            <input type="text" id="live-search-input" placeholder="Search notes by title, subject, or keyword…">
            <button onclick="document.getElementById('live-search-input').form?.submit()">Search</button>
        </div>
        <div id="search-results" class="note-grid mt-3" style="text-align:left;"></div>

        <div class="hero__stats">
            <div class="hero__stat">
                <div class="hero__stat-number"><?= number_format($totalNotes) ?></div>
                <div class="hero__stat-label">Notes Shared</div>
            </div>
            <div class="hero__stat">
                <div class="hero__stat-number"><?= number_format($totalUsers) ?></div>
                <div class="hero__stat-label">Students</div>
            </div>
            <div class="hero__stat">
                <div class="hero__stat-number"><?= number_format($totalDL) ?></div>
                <div class="hero__stat-label">Downloads</div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Notes -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Latest <span class="accent">Notes</span></h2>
            <p>Freshly uploaded study materials from your peers</p>
        </div>
        <?php if ($latestNotes): ?>
        <div class="note-grid">
            <?php foreach ($latestNotes as $note): ?>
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
        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>/notes.php" class="btn btn--outline">View All Notes →</a>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-state__icon">📝</div>
            <p>No notes uploaded yet. Be the first!</p>
            <a href="<?= BASE_URL ?>/user/upload-note.php" class="btn btn--primary">Upload a Note</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Departments -->
<section class="section section--alt">
    <div class="container">
        <div class="section-title">
            <h2>Browse by <span class="accent">Department</span></h2>
            <p>Find notes from your field of study</p>
        </div>
        <div class="dept-grid">
            <?php
            $icons = ['💻','📐','⚛️','🧪','🧬','⚡','⚙️','📈','📚','🎨'];
            foreach ($departments as $i => $dept): ?>
            <a href="<?= BASE_URL ?>/notes.php?dept=<?= $dept['id'] ?>" class="dept-card" style="text-decoration:none;">
                <div class="dept-card__icon"><?= $icons[$i % count($icons)] ?></div>
                <div class="dept-card__name"><?= sanitize($dept['department_name']) ?></div>
                <div class="dept-card__count"><?= $dept['note_count'] ?> notes</div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$extraJS = 'search.js';
require_once __DIR__ . '/includes/footer.php';
?>
