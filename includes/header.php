<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? '';
$basePath = in_array($role, ['student', 'teacher']) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Al-Mizan Quran Academy') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-emblem">۞</div>
            <div>
                <h2>Al-Mizan</h2>
                <span>Quran Hifz Portal</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <?php if ($role === 'student'): ?>
                <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
                <a href="progress.php" class="<?= $currentPage === 'progress.php' ? 'active' : '' ?>">My Quran Progress</a>
                <a href="next-session.php" class="<?= $currentPage === 'next-session.php' ? 'active' : '' ?>">Next Session Prep</a>
                <a href="history.php" class="<?= $currentPage === 'history.php' ? 'active' : '' ?>">Memorization History</a>
                <a href="revision.php" class="<?= $currentPage === 'revision.php' ? 'active' : '' ?>">Revision Tasks</a>
                <a href="profile.php" class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>">Profile & Settings</a>
            <?php elseif ($role === 'teacher'): ?>
                <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Teacher Overview</a>
                <a href="students.php" class="<?= in_array($currentPage, ['students.php', 'student-profile.php']) ? 'active' : '' ?>">My Students</a>
                <a href="assign-preparation.php" class="<?= $currentPage === 'assign-preparation.php' ? 'active' : '' ?>">Assign Preparation</a>
                <a href="session-manage.php" class="<?= $currentPage === 'session-manage.php' ? 'active' : '' ?>">Record Session</a>
                <a href="session-history.php" class="<?= $currentPage === 'session-history.php' ? 'active' : '' ?>">Session History</a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <div class="user-pill">
                <strong><?= e($_SESSION['full_name'] ?? '') ?></strong>
                <span><?= ucfirst(e($role)) ?></span>
            </div>
            <a href="<?= $basePath ?>logout.php" class="btn btn-outline btn-sm btn-block">Sign Out</a>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <button class="menu-toggle" id="menuToggle" aria-label="Toggle Menu">☰</button>
            <h1 class="page-heading"><?= e($pageTitle ?? 'Dashboard') ?></h1>
            <div class="topbar-date"><?= date('l, F j, Y') ?></div>
        </header>
        <div class="content-container">