<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

// Delete user
if (isset($_GET['delete'])) {
    $delId = (int) $_GET['delete'];
    if ($delId !== currentUserId()) {
        getDB()->prepare('DELETE FROM users WHERE id = ?')->execute([$delId]);
        setFlash('success', 'User deleted.');
    } else {
        setFlash('error', 'You cannot delete yourself.');
    }
    redirect(BASE_URL . '/admin/manage-users.php');
}

$users = getDB()->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
$pageTitle = 'Manage Users';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <h1>Manage Users</h1>
        <p class="page-desc"><?= count($users) ?> registered users</p>

        <div class="table-wrap mt-3">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= sanitize($u['name']) ?></td>
                    <td><?= sanitize($u['email']) ?></td>
                    <td><span class="badge badge--<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
                    <td><?= formatDate($u['created_at']) ?></td>
                    <td class="table-actions">
                        <?php if ($u['id'] !== currentUserId()): ?>
                        <a href="?delete=<?= $u['id'] ?>" class="btn btn--danger btn--sm"
                           data-confirm="Delete user <?= sanitize($u['name']) ?>?">Delete</a>
                        <?php else: ?>
                        <span class="text-muted">You</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
