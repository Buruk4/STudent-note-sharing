<?php
/**
 * Navigation Bar
 */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar" id="main-navbar">
    <div class="container navbar__inner">
        <!-- Logo -->
        <a href="<?= BASE_URL ?>/" class="navbar__logo">
            <span class="navbar__logo-icon">📚</span>
            <span class="navbar__logo-text">Note<span class="accent">Hub</span></span>
        </a>

        <!-- Hamburger -->
        <button class="navbar__toggle" id="nav-toggle" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>

        <!-- Links -->
        <ul class="navbar__links" id="nav-links">
            <li><a href="<?= BASE_URL ?>/" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a></li>
            <li><a href="<?= BASE_URL ?>/notes.php" class="<?= $currentPage === 'notes.php' ? 'active' : '' ?>">Notes</a></li>
            <li><a href="<?= BASE_URL ?>/search.php" class="<?= $currentPage === 'search.php' ? 'active' : '' ?>">Search</a></li>
            <li><a href="<?= BASE_URL ?>/about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About</a></li>
            <li><a href="<?= BASE_URL ?>/contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact</a></li>

            <?php if (isLoggedIn()): ?>
                <li class="navbar__dropdown">
                    <button class="navbar__dropdown-btn">
                        <span class="navbar__avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></span>
                        <span class="navbar__user-name"><?= sanitize($_SESSION['user_name'] ?? 'User') ?></span>
                        <svg class="navbar__caret" width="12" height="12" viewBox="0 0 12 12"><path d="M3 5l3 3 3-3" stroke="currentColor" fill="none" stroke-width="1.5"/></svg>
                    </button>
                    <ul class="navbar__dropdown-menu">
                        <li><a href="<?= BASE_URL ?>/user/dashboard.php">Dashboard</a></li>
                        <li><a href="<?= BASE_URL ?>/user/upload-note.php">Upload Note</a></li>
                        <li><a href="<?= BASE_URL ?>/user/my-notes.php">My Notes</a></li>
                        <li><a href="<?= BASE_URL ?>/user/bookmarks.php">Bookmarks</a></li>
                        <li><a href="<?= BASE_URL ?>/user/profile.php">Profile</a></li>
                        <?php if (isAdmin()): ?>
                            <li class="divider"></li>
                            <li><a href="<?= BASE_URL ?>/admin/dashboard.php" class="admin-link">Admin Panel</a></li>
                        <?php endif; ?>
                        <li class="divider"></li>
                        <li><a href="<?= BASE_URL ?>/auth/logout.php" class="logout-link">Logout</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="<?= BASE_URL ?>/auth/login.php" class="btn btn--outline btn--sm">Log In</a></li>
                <li><a href="<?= BASE_URL ?>/auth/register.php" class="btn btn--primary btn--sm">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<?php
// Flash message banner
$flash = getFlash();
if ($flash): ?>
<div class="flash flash--<?= $flash['type'] ?>" id="flash-msg">
    <span><?= sanitize($flash['message']) ?></span>
    <button class="flash__close" onclick="this.parentElement.remove()">&times;</button>
</div>
<?php endif; ?>
