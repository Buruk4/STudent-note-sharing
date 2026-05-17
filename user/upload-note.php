<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = sanitize($_POST['title'] ?? '');
    $desc    = sanitize($_POST['description'] ?? '');
    $deptId  = (int) ($_POST['department_id'] ?? 0);

    if (!$title)  $errors[] = 'Title is required.';
    if (!$deptId)  $errors[] = 'Please select a department.';
    if (!isset($_FILES['note_file']) || $_FILES['note_file']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Please select a file to upload.';
    }

    if (empty($errors)) {
        $upload = handleFileUpload($_FILES['note_file']);
        if (!$upload['success']) {
            $errors[] = $upload['error'];
        } else {
            $stmt = getDB()->prepare('INSERT INTO notes (user_id, department_id, title, description, file_path) VALUES (?,?,?,?,?)');
            $stmt->execute([currentUserId(), $deptId, $title, $desc, $upload['filename']]);
            setFlash('success', 'Note uploaded successfully!');
            redirect(BASE_URL . '/user/my-notes.php');
        }
    }
}

$departments = getAllDepartments();
$pageTitle = 'Upload Note';
$extraCSS  = 'dashboard.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="dash-layout">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <main class="dash-main">
        <h1>Upload Note</h1>
        <p class="page-desc">Share your study materials with the community</p>

        <?php if ($errors): ?>
        <div class="flash flash--error" style="margin-bottom:20px;">
            <?= implode('<br>', array_map('sanitize', $errors)) ?>
        </div>
        <?php endif; ?>

        <div class="card" style="max-width:560px;transform:none;">
            <form method="POST" enctype="multipart/form-data" data-validate>
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" required
                           value="<?= sanitize($title ?? '') ?>" placeholder="e.g. Data Structures Chapter 5 Notes">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Brief summary of the note…" rows="4"><?= sanitize($desc ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="department_id">Department</label>
                    <select id="department_id" name="department_id" required>
                        <option value="">Select department</option>
                        <?php foreach ($departments as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= ($deptId ?? 0)==$d['id']?'selected':'' ?>>
                            <?= sanitize($d['department_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="note_file">File (PDF, DOCX, PPTX, JPG, PNG — max 10MB)</label>
                    <input type="file" id="note_file" name="note_file" required
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png">
                </div>
                <button type="submit" class="btn btn--primary btn--block">📤 Upload Note</button>
            </form>
        </div>
    </main>
</div>

<?php
$extraJS = 'validation.js';
require_once __DIR__ . '/../includes/footer.php';
?>
