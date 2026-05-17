<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$errors = [];

// Add department
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = sanitize($_POST['department_name'] ?? '');
    if (!$name) { $errors[] = 'Department name is required.'; }
    else {
        $stmt = getDB()->prepare('INSERT INTO departments (department_name) VALUES (?)');
        try { $stmt->execute([$name]); setFlash('success', 'Department added.'); }
        catch (PDOException $e) { setFlash('error', 'Department already exists.'); }
        redirect(BASE_URL . '/admin/manage-departments.php');
    }
}

// Delete department
if (isset($_GET['delete'])) {
    $delId = (int) $_GET['delete'];
    $cnt = getDB()->prepare('SELECT COUNT(*) FROM notes WHERE department_id = ?');
    $cnt->execute([$delId]);
    if ((int)$cnt->fetchColumn() > 0) {
        setFlash('error', 'Cannot delete: department has notes.');
    } else {
        getDB()->prepare('DELETE FROM departments WHERE id = ?')->execute([$delId]);
        setFlash('success', 'Department deleted.');
    }
    redirect(BASE_URL . '/admin/manage-departments.php');
}

$departments = getDB()->query('
    SELECT d.*, COUNT(n.id) AS note_count
    FROM departments d LEFT JOIN notes n ON d.id = n.department_id
    GROUP BY d.id ORDER BY d.department_name
')->fetchAll();

$pageTitle = 'Manage Departments';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <h1>Manage Departments</h1>
        <p class="page-desc"><?= count($departments) ?> departments</p>

        <div class="card mt-3" style="max-width:400px;transform:none;">
            <h3 class="mb-2">Add Department</h3>
            <form method="POST" class="flex gap-2">
                <input type="text" name="department_name" placeholder="Department name" required style="flex:1;padding:10px 14px;background:var(--bg-input);border:1px solid var(--border);border-radius:var(--radius-sm);color:var(--text-primary);font-family:var(--font-body);">
                <button type="submit" name="add" class="btn btn--primary btn--sm">Add</button>
            </form>
        </div>

        <div class="table-wrap mt-3">
            <table>
                <thead><tr><th>Department</th><th>Notes</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($departments as $d): ?>
                <tr>
                    <td><?= sanitize($d['department_name']) ?></td>
                    <td><?= $d['note_count'] ?></td>
                    <td class="table-actions">
                        <a href="?delete=<?= $d['id'] ?>" class="btn btn--danger btn--sm"
                           data-confirm="Delete <?= sanitize($d['department_name']) ?>?">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
