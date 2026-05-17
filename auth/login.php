<?php
require_once __DIR__ . '/../includes/functions.php';
if (isLoggedIn()) redirect(BASE_URL . '/user/dashboard.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email) $errors[] = 'Email is required.';
    if (!$password) $errors[] = 'Password is required.';

    if (empty($errors)) {
        $user = getUserByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            setFlash('success', 'Welcome back, ' . $user['name'] . '!');
            redirect(BASE_URL . '/user/dashboard.php');
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Log In';
$extraCSS  = 'auth.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="auth-page">
    <div class="auth-card">
        <h1>Welcome Back</h1>
        <p class="subtitle">Log in to access your notes and dashboard</p>

        <?php if ($errors): ?>
            <div class="flash flash--error" style="margin:0 0 20px;">
                <?= implode('<br>', array_map('sanitize', $errors)) ?>
            </div>
        <?php endif; ?>

        <form method="POST" data-validate>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required
                       value="<?= sanitize($email ?? '') ?>" placeholder="you@university.edu">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn--primary btn--block">Log In</button>
        </form>

        <p class="form-footer">
            <a href="<?= BASE_URL ?>/auth/forgot-password.php">Forgot password?</a>
        </p>
        <div class="divider-text">or</div>
        <p class="form-footer">
            Don't have an account? <a href="<?= BASE_URL ?>/auth/register.php">Sign Up</a>
        </p>
    </div>
</main>

<?php
$extraJS = 'validation.js';
require_once __DIR__ . '/../includes/footer.php';
?>
