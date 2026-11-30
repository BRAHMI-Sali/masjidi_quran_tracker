<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('student');
$student = getStudentProfile($pdo, $_SESSION['user_id']);
$progressPct = calculateProgressPercentage((int)$student['total_ayahs_memorized']);

// Fetch Next Session Assignment
$stmt = $pdo->prepare("
    SELECT a.*, s.name_english, s.name_arabic 
    FROM assignments a 
    JOIN surahs s ON a.surah_id = s.id 
    WHERE a.student_id = ? AND a.status = 'Pending' 
    ORDER BY a.session_datetime ASC LIMIT 1
");
$stmt->execute([$student['id']]);
$nextSession = $stmt->fetch();

// Fetch Pending Revisions Count
$revStmt = $pdo->prepare("SELECT COUNT(*) FROM revision_tasks WHERE student_id = ? AND status = 'Needs Revision'");
$revStmt->execute([$student['id']]);
$pendingRevisions = (int)$revStmt->fetchColumn();

// Fetch Recent Memorization History
$histStmt = $pdo->prepare("
    SELECT mp.*, s.name_english, s.name_arabic 
    FROM memorization_progress mp 
    JOIN surahs s ON mp.surah_id = s.id 
    WHERE mp.student_id = ? 
    ORDER BY mp.date_memorized DESC LIMIT 5
");
$histStmt->execute([$student['id']]);
$recentHistory = $histStmt->fetchAll();

$pageTitle = 'Student Dashboard';
require_once '../includes/header.php';
?>

<div class="geometric-banner">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <div>
            <p style="font-size:0.85rem; color:#d4e5df;">Assalamu Alaikum, <?= e($student['full_name']) ?></p>
            <h2 style="font-size:1.5rem; margin:0.25rem 0;">Current Position: Surah <?= e($student['current_surah_en']) ?> (Ayah <?= (int)$student['last_memorized_ayah'] ?>)</h2>
            <p style="font-size:0.9rem; color:#d4e5df;">Teacher: <?= e($student['teacher_name']) ?> • <?= e($student['halaqah_name']) ?></p>
        </div>
        <div class="arabic-text" style="font-size:2rem; color:var(--gold-accent);">
            سورة <?= e($student['current_surah_ar']) ?>
        </div>
    </div>
</div>

<!-- A. Learning Progress Overview -->
<div class="grid-4">
    <div class="stat-card">
        <div class="stat-label">Current Level</div>
        <div class="stat-value"><?= e($student['current_level']) ?></div>
        <div class="stat-sub">Status: <span class="badge <?= getBadgeClass($student['progress_status']) ?>"><?= e($student['progress_status']) ?></span></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Current Juz & Hizb</div>
        <div class="stat-value">Juz <?= (int)$student['current_juz'] ?> • Hizb <?= (int)$student['current_hizb'] ?></div>
        <div class="stat-sub">Out of 30 Juz / 60 Hizbs</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Last Memorized Ayah</div>
        <div class="stat-value">Ayah <?= (int)$student['last_memorized_ayah'] ?> / <?= (int)$student['current_surah_total'] ?></div>
        <div class="stat-sub">Surah <?= e($student['current_surah_en']) ?> (#<?= (int)$student['current_surah_id'] ?>)</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Memorized</div>
        <div class="stat-value"><?= number_format((int)$student['total_ayahs_memorized']) ?> Ayahs</div>
        <div class="stat-sub"><?= $progressPct ?>% of Holy Quran</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Overall Quran Memorization Progress</h3>
        <span style="font-weight:700; color:var(--emerald-main);"><?= $progressPct ?>% Completed</span>
    </div>
    <div class="progress-wrapper">
        <div class="progress-meta">
            <span>Juz <?= (int)$student['current_juz'] ?> of 30</span>
            <span><?= number_format((int)$student['total_ayahs_memorized']) ?> / 6,236 Ayahs</span>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" style="width: <?= max(2, $progressPct) ?>%;"></div>
        </div>
    </div>
</div>

<!-- B. Next Session Preparation -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Next Session Preparation</h3>
        <a href="next-session.php" class="btn btn-primary btn-sm">View Full Details</a>
    </div>

    <?php if ($nextSession): ?>
        <div class="highlight-box">
            <div class="grid-2" style="margin-bottom:0.75rem;">
                <div>
                    <span class="stat-label">New Memorization Target</span>
                    <div style="font-size:1.15rem; font-weight:700; color:var(--emerald-dark); margin-top:0.2rem;">
                        Surah <?= e($nextSession['name_english']) ?> (<?= e($nextSession['name_arabic']) ?>) — Ayahs <?= (int)$nextSession['ayah_start'] ?> to <?= (int)$nextSession['ayah_end'] ?>
                    </div>
                </div>
                <div>
                    <span class="stat-label">Scheduled Session Date & Time</span>
                    <div style="font-size:1.05rem; font-weight:700; color:var(--emerald-dark); margin-top:0.2rem;">
                        <?= date('l, M j, Y \a\t g:i A', strtotime($nextSession['session_datetime'])) ?>
                    </div>
                </div>
            </div>
            <p style="margin-bottom:0.5rem;"><strong>Revision Portion (Muraja'ah):</strong> <?= e($nextSession['revision_portion']) ?></p>
            <?php if ($nextSession['instructions']): ?>
                <p style="color:var(--text-muted); font-size:0.92rem;"><strong>Teacher Instructions:</strong> <?= e($nextSession['instructions']) ?></p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <p style="color:var(--text-muted);">No upcoming session assignment has been scheduled yet.</p>
    <?php endif; ?>
</div>

<!-- C & D Quick Summary -->
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Memorization Log</h3>
            <a href="history.php" class="btn btn-outline-dark btn-sm">Full History</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Surah</th>
                        <th>Ayahs</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentHistory as $item): ?>
                        <tr>
                            <td><?= e($item['name_english']) ?></td>
                            <td><?= (int)$item['ayah_start'] ?>–<?= (int)$item['ayah_end'] ?></td>
                            <td><span class="badge <?= getBadgeClass($item['performance']) ?>"><?= e($item['performance']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Revision Status</h3>
            <a href="revision.php" class="btn btn-outline-dark btn-sm">Manage Revisions</a>
        </div>
        <p style="margin-bottom:1rem;">You currently have <strong><?= $pendingRevisions ?> portion(s)</strong> marked for revision before your next Halaqah.</p>
        <div class="progress-wrapper">
            <div class="progress-meta">
                <span>Current Surah Completion (<?= e($student['current_surah_en']) ?>)</span>
                <span><?= (int)$student['last_memorized_ayah'] ?> / <?= (int)$student['current_surah_total'] ?> Ayahs</span>
            </div>
            <?php $surahPct = round(($student['last_memorized_ayah'] / max(1, $student['current_surah_total'])) * 100); ?>
            <div class="progress-bar">
                <div class="progress-fill gold" style="width: <?= $surahPct ?>%;"></div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>