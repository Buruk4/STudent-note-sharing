<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$noteId = (int) ($_GET['id'] ?? 0);
$note = getNoteById($noteId);
if (!$note || $note['user_id'] !== currentUserId()) {
    setFlash('error', 'Note not found or access denied.');
    redirect(BASE_URL . '/user/my-notes.php');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = sanitize($_POST['title'] ?? '');
    $desc   = sanitize($_POST['description'] ?? '');
    $deptId = (int) ($_POST['department_id'] ?? 0);

    if (!$title) $errors[] = 'Title is required.';
    if (!$deptId) $errors[] = 'Department is required.';

    $newFile = $note['file_path'];
    if (isset($_FILES['note_file']) && $_FILES['note_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = handleFileUpload($_FILES['note_file']);
        if (!$upload['success']) { $errors[] = $upload['error']; }
        else {
            // Delete old file
            $old = UPLOAD_DIR . basename($note['file_path']);
            if (file_exists($old)) unlink($old);
            $newFile = $upload['filename'];
        }
    }

    if (empty($errors)) {
        $stmt = getDB()->prepare('UPDATE notes SET title=?, description=?, department_id=?, file_path=? WHERE id=? AND user_id=?');
        $stmt->execute([$title, $desc, $deptId, $newFile, $noteId, currentUserId()]);
        setFlash('success', 'Note updated!');
        redirect(BASE_URL . '/user/my-notes.php');
    }
}

$departments = getAllDepartments();
$pageTitle = 'Edit Note';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <h1>Edit Note</h1>
        <p class="page-desc">Update "<?= sanitize($note['title']) ?>"</p>

        <?php if ($errors): ?>
        <div class="flash flash--error" style="margin-bottom:20px;">
            <?= implode('<br>', array_map('sanitize', $errors)) ?>
        </div>
        <?php endif; ?>

        <div class="card" style="max-width:560px;transform:none;">
            <form method="POST" enctype="multipart/form-data" data-validate>
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" required value="<?= sanitize($note['title']) ?>">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"><?= sanitize($note['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="department_id">Department</label>
                    <select id="department_id" name="department_id" required>
                        <?php foreach ($departments as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= $note['department_id']==$d['id']?'selected':'' ?>>
                            <?= sanitize($d['department_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="note_file">Replace File <span class="text-muted">(optional — current: <?= sanitize(basename($note['file_path'])) ?>)</span></label>
                    <input type="file" id="note_file" name="note_file" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn--primary">Save Changes</button>
                    <a href="<?= BASE_URL ?>/user/my-notes.php" class="btn btn--outline">Cancel</a>
                </div>
            </form>
        </div>
    </main>
</div>

<?php
$extraJS = 'validation.js';
require_once __DIR__ . '/../includes/footer.php';
?>
