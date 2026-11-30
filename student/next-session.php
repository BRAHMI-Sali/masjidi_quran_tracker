<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('student');
$student = getStudentProfile($pdo, $_SESSION['user_id']);

$stmt = $pdo->prepare("
    SELECT a.*, s.name_english, s.name_arabic, s.juz_start, s.hizb_start
    FROM assignments a
    JOIN surahs s ON a.surah_id = s.id
    WHERE a.student_id = ?
    ORDER BY a.session_datetime DESC
");
$stmt->execute([$student['id']]);
$assignments = $stmt->fetchAll();

$pageTitle = 'Next Session Preparation';
require_once '../includes/header.php';
?>

<?php foreach ($assignments as $a): ?>
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Surah <?= e($a['name_english']) ?> (<?= e($a['name_arabic']) ?>)</h3>
                <span style="font-size:0.85rem; color:var(--text-muted);">Juz <?= (int)$a['juz_start'] ?> • Hizb <?= (int)$a['hizb_start'] ?></span>
            </div>
            <span class="badge <?= getBadgeClass($a['status']) ?>"><?= e($a['status']) ?></span>
        </div>

        <div class="grid-2">
            <div class="highlight-box">
                <div class="stat-label">New Hifz Portion</div>
                <div style="font-size:1.25rem; font-weight:700; color:var(--emerald-dark); margin:0.35rem 0;">
                    Ayah <?= (int)$a['ayah_start'] ?> to Ayah <?= (int)$a['ayah_end'] ?>
                </div>
                <p style="font-size:0.9rem;">Total Ayahs to memorize: <strong><?= ((int)$a['ayah_end'] - (int)$a['ayah_start'] + 1) ?></strong></p>
            </div>

            <div style="background:var(--beige-bg); padding:1.25rem; border-radius:8px; border:1px solid var(--border-color);">
                <div class="stat-label">Session Schedule</div>
                <div style="font-size:1.1rem; font-weight:700; margin:0.35rem 0;">
                    <?= date('l, F j, Y', strtotime($a['session_datetime'])) ?>
                </div>
                <p style="font-size:0.9rem; color:var(--emerald-main); font-weight:600;">
                    Time: <?= date('g:i A', strtotime($a['session_datetime'])) ?>
                </p>
            </div>
        </div>

        <p style="margin-bottom:0.65rem;"><strong>Required Revision (Muraja'ah):</strong> <?= e($a['revision_portion']) ?></p>
        <p><strong>Teacher Instructions:</strong> <?= e($a['instructions'] ?: 'No special instructions provided.') ?></p>
    </div>
<?php endforeach; ?>

<?php if (empty($assignments)): ?>
    <div class="card"><p>No preparation assignments recorded yet.</p></div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>