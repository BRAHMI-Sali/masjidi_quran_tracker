<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('student');
$student = getStudentProfile($pdo, $_SESSION['user_id']);
$surahs = getAllSurahs($pdo);

// Calculate memorized Ayahs per Surah
$stmt = $pdo->prepare("SELECT surah_id, MAX(ayah_end) AS max_ayah FROM memorization_progress WHERE student_id = ? GROUP BY surah_id");
$stmt->execute([$student['id']]);
$memorizedMap = [];
foreach ($stmt->fetchAll() as $row) {
    $memorizedMap[$row['surah_id']] = (int)$row['max_ayah'];
}

$pageTitle = 'My Quran Progress';
require_once '../includes/header.php';
?>

<div class="grid-4">
    <div class="stat-card">
        <div class="stat-label">Current Juz</div>
        <div class="stat-value">Juz <?= (int)$student['current_juz'] ?> / 30</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Current Hizb</div>
        <div class="stat-value">Hizb <?= (int)$student['current_hizb'] ?> / 60</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Active Surah</div>
        <div class="stat-value"><?= e($student['current_surah_en']) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Quran Completion</div>
        <div class="stat-value"><?= calculateProgressPercentage((int)$student['total_ayahs_memorized']) ?>%</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">114 Surahs Memorization Tracker</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Surah (English)</th>
                    <th>Arabic</th>
                    <th>Juz / Hizb</th>
                    <th>Memorized</th>
                    <th>Progress</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($surahs as $s): 
                    $done = $memorizedMap[$s['id']] ?? 0;
                    if ($s['id'] == $student['current_surah_id'] && $student['last_memorized_ayah'] > $done) {
                        $done = (int)$student['last_memorized_ayah'];
                    }
                    $pct = min(100, round(($done / $s['total_ayahs']) * 100));
                ?>
                    <tr>
                        <td><?= (int)$s['id'] ?></td>
                        <td><strong><?= e($s['name_english']) ?></strong></td>
                        <td class="arabic-text"><?= e($s['name_arabic']) ?></td>
                        <td>Juz <?= (int)$s['juz_start'] ?> • Hizb <?= (int)$s['hizb_start'] ?></td>
                        <td><?= $done ?> / <?= (int)$s['total_ayahs'] ?> Ayahs</td>
                        <td style="min-width:160px;">
                            <div class="progress-bar">
                                <div class="progress-fill <?= $pct === 100 ? '' : 'gold' ?>" style="width: <?= $pct ?>%;"></div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>