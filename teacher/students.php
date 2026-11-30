<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('teacher');
$teacher = getTeacherProfile($pdo, $_SESSION['user_id']);

$stmt = $pdo->prepare("
    SELECT s.*, u.full_name, u.email, su.name_english AS current_surah_en, su.name_arabic AS current_surah_ar
    FROM students s
    JOIN users u ON s.user_id = u.id
    JOIN surahs su ON s.current_surah_id = su.id
    WHERE s.teacher_id = ?
    ORDER BY u.full_name ASC
");
$stmt->execute([$teacher['id']]);
$students = $stmt->fetchAll();

$pageTitle = 'My Students';
require_once '../includes/header.php';
?>

<div class="grid-2">
    <?php foreach ($students as $st): 
        $pct = calculateProgressPercentage((int)$st['total_ayahs_memorized']);
    ?>
        <div class="card" style="margin-bottom:0;">
            <div class="card-header">
                <div>
                    <h3 class="card-title"><?= e($st['full_name']) ?></h3>
                    <span style="font-size:0.82rem; color:var(--text-muted);"><?= e($st['current_level']) ?> • <?= e($st['email']) ?></span>
                </div>
                <span class="badge <?= getBadgeClass($st['progress_status']) ?>"><?= e($st['progress_status']) ?></span>
            </div>

            <p style="margin-bottom:0.5rem;">
                <strong>Current Position:</strong> Surah <?= e($st['current_surah_en']) ?> (Ayah <?= (int)$st['last_memorized_ayah'] ?>) — Juz <?= (int)$st['current_juz'] ?>, Hizb <?= (int)$st['current_hizb'] ?>
            </p>

            <div class="progress-wrapper">
                <div class="progress-meta">
                    <span>Memorized: <?= number_format((int)$st['total_ayahs_memorized']) ?> Ayahs</span>
                    <span><?= $pct ?>%</span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:<?= max(3, $pct) ?>%;"></div></div>
            </div>

            <div style="display:flex; gap:0.6rem; margin-top:1.1rem; flex-wrap:wrap;">
                <a href="student-profile.php?id=<?= (int)$st['id'] ?>" class="btn btn-primary btn-sm">Open Profile</a>
                <a href="assign-preparation.php?student_id=<?= (int)$st['id'] ?>" class="btn btn-outline-dark btn-sm">Assign Prep</a>
                <a href="session-manage.php?student_id=<?= (int)$st['id'] ?>" class="btn btn-outline-dark btn-sm">Record Session</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once '../includes/footer.php'; ?>