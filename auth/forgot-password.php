<?php
require_once __DIR__ . '/../includes/functions.php';
$submitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = true;
}
$pageTitle = 'Forgot Password';
$extraCSS  = 'auth.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="auth-page">
    <div class="auth-card">
        <h1>Reset Password</h1>
        <p class="subtitle">Enter your email to receive reset instructions</p>

        <?php if ($submitted): ?>
            <div class="flash flash--success" style="margin:0 0 20px;">
                If an account with that email exists, a reset link has been sent.
            </div>
        <?php endif; ?>

        <form method="POST" data-validate>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="you@university.edu">
            </div>
            <button type="submit" class="btn btn--primary btn--block">Send Reset Link</button>
        </form>

        <p class="form-footer mt-2">
            Remember your password? <a href="<?= BASE_URL ?>/auth/login.php">Log In</a>
        </p>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
