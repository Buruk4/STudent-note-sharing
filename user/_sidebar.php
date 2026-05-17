<?php
/** User Sidebar (included by user pages) */
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="dash-sidebar">
    <div class="dash-sidebar__section">Menu</div>
    <nav class="dash-sidebar__nav">
        <a href="<?= BASE_URL ?>/user/dashboard.php" class="<?= $current==='dashboard.php'?'active':'' ?>">
            <span class="nav-icon">📊</span> Dashboard
        </a>
        <a href="<?= BASE_URL ?>/user/upload-note.php" class="<?= $current==='upload-note.php'?'active':'' ?>">
            <span class="nav-icon">📤</span> Upload Note
        </a>
        <a href="<?= BASE_URL ?>/user/my-notes.php" class="<?= $current==='my-notes.php'?'active':'' ?>">
            <span class="nav-icon">📋</span> My Notes
        </a>
        <a href="<?= BASE_URL ?>/user/bookmarks.php" class="<?= $current==='bookmarks.php'?'active':'' ?>">
            <span class="nav-icon">🔖</span> Bookmarks
        </a>
        <a href="<?= BASE_URL ?>/user/profile.php" class="<?= $current==='profile.php'?'active':'' ?>">
            <span class="nav-icon">👤</span> Profile
        </a>
    </nav>
    <?php if (isAdmin()): ?>
    <div class="dash-sidebar__section">Admin</div>
    <nav class="dash-sidebar__nav">
        <a href="<?= BASE_URL ?>/admin/dashboard.php"><span class="nav-icon">🛡️</span> Admin Panel</a>
    </nav>
    <?php endif; ?>
</aside>
