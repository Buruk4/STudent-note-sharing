<?php
require_once __DIR__ . '/../includes/functions.php';
if (isLoggedIn()) redirect(BASE_URL . '/user/dashboard.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['name'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name)                    $errors[] = 'Name is required.';
    if (!$email)                   $errors[] = 'Email is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
    if (strlen($password) < 6)     $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)    $errors[] = 'Passwords do not match.';

    if (empty($errors) && getUserByEmail($email)) {
        $errors[] = 'An account with this email already exists.';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = getDB()->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $hash]);
        $userId = getDB()->lastInsertId();

        $_SESSION['user_id']   = (int) $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = 'student';
        setFlash('success', 'Account created! Welcome to NoteHub.');
        redirect(BASE_URL . '/user/dashboard.php');
    }
}

$pageTitle = 'Sign Up';
$extraCSS  = 'auth.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="auth-page">
    <div class="auth-card">
        <h1>Create Account</h1>
        <p class="subtitle">Join NoteHub and start sharing notes</p>

        <?php if ($errors): ?>
            <div class="flash flash--error" style="margin:0 0 20px;">
                <?= implode('<br>', array_map('sanitize', $errors)) ?>
            </div>
        <?php endif; ?>

        <form method="POST" data-validate>
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required
                       value="<?= sanitize($name ?? '') ?>" placeholder="Your full name">
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required
                       value="<?= sanitize($email ?? '') ?>" placeholder="you@university.edu">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Min 6 characters">
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="Re-enter password">
            </div>
            <button type="submit" class="btn btn--primary btn--block">Create Account</button>
        </form>

        <div class="divider-text">or</div>
        <p class="form-footer">
            Already have an account? <a href="<?= BASE_URL ?>/auth/login.php">Log In</a>
        </p>
    </div>
</main>

<?php
$extraJS = 'validation.js';
require_once __DIR__ . '/../includes/footer.php';
?>
