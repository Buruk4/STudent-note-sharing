<?php
/** Admin Sidebar */
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="dash-sidebar">
    <div class="dash-sidebar__section">Admin</div>
    <nav class="dash-sidebar__nav">
        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="<?= $current==='dashboard.php'?'active':'' ?>">
            <span class="nav-icon">📊</span> Overview
        </a>
        <a href="<?= BASE_URL ?>/admin/manage-users.php" class="<?= $current==='manage-users.php'?'active':'' ?>">
            <span class="nav-icon">👥</span> Users
        </a>
        <a href="<?= BASE_URL ?>/admin/manage-notes.php" class="<?= $current==='manage-notes.php'?'active':'' ?>">
            <span class="nav-icon">📝</span> Notes
        </a>
        <a href="<?= BASE_URL ?>/admin/manage-departments.php" class="<?= $current==='manage-departments.php'?'active':'' ?>">
            <span class="nav-icon">🏛️</span> Departments
        </a>
        <a href="<?= BASE_URL ?>/admin/reports.php" class="<?= $current==='reports.php'?'active':'' ?>">
            <span class="nav-icon">📈</span> Reports
        </a>
    </nav>
    <div class="dash-sidebar__section">User</div>
    <nav class="dash-sidebar__nav">
        <a href="<?= BASE_URL ?>/user/dashboard.php"><span class="nav-icon">🏠</span> My Dashboard</a>
    </nav>
</aside>
