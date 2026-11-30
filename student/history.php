<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('student');
$student = getStudentProfile($pdo, $_SESSION['user_id']);

$stmt = $pdo->prepare("
    SELECT mp.*, s.name_english, s.name_arabic
    FROM memorization_progress mp
    JOIN surahs s ON mp.surah_id = s.id
    WHERE mp.student_id = ?
    ORDER BY mp.date_memorized DESC
");
$stmt->execute([$student['id']]);
$history = $stmt->fetchAll();

$pageTitle = 'My Memorization History';
require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Completed Memorization Records</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Surah</th>
                    <th>Ayah Range</th>
                    <th>Performance</th>
                    <th>Teacher Feedback</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $row): ?>
                    <tr>
                        <td><?= date('M j, Y', strtotime($row['date_memorized'])) ?></td>
                        <td><strong><?= e($row['name_english']) ?></strong> <span class="arabic-text">(<?= e($row['name_arabic']) ?>)</span></td>
                        <td>Ayahs <?= (int)$row['ayah_start'] ?> – <?= (int)$row['ayah_end'] ?></td>
                        <td><span class="badge <?= getBadgeClass($row['performance']) ?>"><?= e($row['performance']) ?></span></td>
                        <td><?= e($row['teacher_feedback'] ?: '—') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>