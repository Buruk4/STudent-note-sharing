<?php
/**
 * Footer
 */
?>
    <footer class="footer">
        <div class="container footer__inner">
            <div class="footer__brand">
                <a href="<?= BASE_URL ?>/" class="navbar__logo">
                    <span class="navbar__logo-icon">📚</span>
                    <span class="navbar__logo-text">Note<span class="accent">Hub</span></span>
                </a>
                <p class="footer__tagline">Empowering students to share knowledge, one note at a time.</p>
            </div>
            <div class="footer__links">
                <div class="footer__col">
                    <h4>Platform</h4>
                    <a href="<?= BASE_URL ?>/notes.php">Browse Notes</a>
                    <a href="<?= BASE_URL ?>/search.php">Search</a>
                    <a href="<?= BASE_URL ?>/about.php">About</a>
                    <a href="<?= BASE_URL ?>/contact.php">Contact</a>
                </div>
                <div class="footer__col">
                    <h4>Account</h4>
                    <a href="<?= BASE_URL ?>/auth/login.php">Log In</a>
                    <a href="<?= BASE_URL ?>/auth/register.php">Sign Up</a>
                    <a href="<?= BASE_URL ?>/user/dashboard.php">Dashboard</a>
                </div>
            </div>
        </div>
        <div class="footer__bottom">
            <div class="container">
                <p>&copy; <?= date('Y') ?> NoteHub. Built for students, by students.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
    <?php if (isset($extraJS)): ?>
        <script src="<?= BASE_URL ?>/assets/js/<?= $extraJS ?>"></script>
    <?php endif; ?>
</body>
</html>
