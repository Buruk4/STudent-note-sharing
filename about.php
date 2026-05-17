<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="section page-padding">
    <div class="container" style="max-width:800px;">
        <div class="section-title" style="text-align:left;">
            <h1>About <span class="accent">NoteHub</span></h1>
        </div>

        <div class="card" style="transform:none;">
            <h3 style="margin-bottom:16px;">Our Mission</h3>
            <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:24px;">
                NoteHub was created to solve a simple problem: students create amazing study materials, but they're scattered across personal drives, WhatsApp groups, and lost flash drives. We built a centralized platform where every student can upload, discover, and download the notes they need — organized by department and easily searchable.
            </p>

            <h3 style="margin-bottom:16px;">How It Works</h3>
            <div class="stat-grid" style="margin-bottom:24px;">
                <div class="stat-card">
                    <div class="stat-card__icon">📤</div>
                    <div class="stat-card__label" style="font-size:.938rem;color:var(--text-primary);font-weight:600;">Upload</div>
                    <p class="text-muted mt-1" style="font-size:.813rem;">Share your notes in PDF, DOCX, or PPTX format.</p>
                </div>
                <div class="stat-card">
                    <div class="stat-card__icon">🔍</div>
                    <div class="stat-card__label" style="font-size:.938rem;color:var(--text-primary);font-weight:600;">Discover</div>
                    <p class="text-muted mt-1" style="font-size:.813rem;">Search by title, department, or keyword.</p>
                </div>
                <div class="stat-card">
                    <div class="stat-card__icon">📥</div>
                    <div class="stat-card__label" style="font-size:.938rem;color:var(--text-primary);font-weight:600;">Download</div>
                    <p class="text-muted mt-1" style="font-size:.813rem;">Get the materials you need, free forever.</p>
                </div>
            </div>

            <h3 style="margin-bottom:16px;">Built With</h3>
            <p style="color:var(--text-secondary);line-height:1.8;">
                NoteHub is built using <strong>HTML5</strong>, <strong>CSS3</strong>, <strong>Vanilla JavaScript</strong>, <strong>PHP</strong>, and <strong>MySQL</strong> — no frameworks, just clean, maintainable code.
            </p>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
