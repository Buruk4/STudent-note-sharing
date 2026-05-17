<?php
/**
 * HTML <head> — included at the top of every page.
 * Expects: $pageTitle (string)
 */
require_once __DIR__ . '/config.php';
$pageTitle = isset($pageTitle) ? sanitize($pageTitle) . ' | NoteHub' : 'NoteHub — Student Note Sharing';
$pageDesc  = $pageDesc ?? 'Upload, search, and download academic notes. A student-built platform for sharing study materials.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $pageDesc ?>">
    <title><?= $pageTitle ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <?php if (isset($extraCSS)): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/<?= $extraCSS ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/responsive.css">
</head>
<body>
