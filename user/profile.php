<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$errors = [];
$user = getUser(currentUserId());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $pw    = $_POST['new_password'] ?? '';
    $pwc   = $_POST['confirm_password'] ?? '';

    if (!$name)  $errors[] = 'Name is required.';
    if (!$email) $errors[] = 'Email is required.';
    if ($pw && strlen($pw) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($pw && $pw !== $pwc) $errors[] = 'Passwords do not match.';

    // Check email uniqueness (excluding self)
    if ($email !== $user['email']) {
        $existing = getUserByEmail($email);
        if ($existing) $errors[] = 'Email is already taken.';
    }

    if (empty($errors)) {
        $sql = 'UPDATE users SET name = ?, email = ?';
        $params = [$name, $email];
        if ($pw) { $sql .= ', password = ?'; $params[] = password_hash($pw, PASSWORD_DEFAULT); }
        $sql .= ' WHERE id = ?';
        $params[] = currentUserId();
        getDB()->prepare($sql)->execute($params);
        $_SESSION['user_name'] = $name;
        setFlash('success', 'Profile updated!');
        redirect(BASE_URL . '/user/profile.php');
    }
}

$pageTitle = 'Profile';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <h1>Profile</h1>
        <p class="page-desc">Manage your account settings</p>

        <?php if ($errors): ?>
        <div class="flash flash--error" style="margin-bottom:20px;">
            <?= implode('<br>', array_map('sanitize', $errors)) ?>
        </div>
        <?php endif; ?>

        <div class="card" style="max-width:500px;transform:none;">
            <form method="POST" data-validate>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required value="<?= sanitize($user['name']) ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required value="<?= sanitize($user['email']) ?>">
                </div>
                <div class="form-group">
                    <label for="new_password">New Password <span class="text-muted">(leave blank to keep current)</span></label>
                    <input type="password" id="new_password" name="new_password" placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn--primary">Save Changes</button>
            </form>
        </div>
    </main>
</div>

<?php
$extraJS = 'validation.js';
require_once __DIR__ . '/../includes/footer.php';
?>
