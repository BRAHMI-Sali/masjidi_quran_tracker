<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('teacher');
$teacher = getTeacherProfile($pdo, $_SESSION['user_id']);

$stmt = $pdo->prepare("
    SELECT se.*, u.full_name AS student_name, s.name_english
    FROM sessions se
    JOIN students st ON se.student_id = st.id
    JOIN users u ON st.user_id = u.id
    JOIN surahs s ON se.surah_id = s.id
    WHERE se.teacher_id = ?
    ORDER BY se.session_date DESC, se.id DESC
");
$stmt->execute([$teacher['id']]);
$sessions = $stmt->fetchAll();

$pageTitle = 'Session History';
require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Recorded Halaqah Sessions</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Surah & Ayahs</th>
                    <th>Prep Done</th>
                    <th>Quality</th>
                    <th>Mistakes / Notes</th>
                    <th>Feedback</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sessions as $se): ?>
                    <tr>
                        <td>
                            <?= date('M j, Y', strtotime($se['session_date'])) ?>
                        </td>
                        <td><strong>
                                <?= e($se['student_name']) ?>
                            </strong></td>
                        <td>
                            <?= e($se['name_english']) ?> (
                            <?= (int) $se['ayah_start'] ?>–
                            <?= (int) $se['ayah_end'] ?>)
                        </td>
                        <td>
                            <?= $se['prep_completed'] ? 'Yes' : 'No' ?>
                        </td>
                        <td><span class="badge <?= getBadgeClass($se['quality']) ?>">
                                <?= e($se['quality']) ?>
                            </span></td>
                        <td>
                            <?= e($se['mistakes'] ?: 'None') ?>
                        </td>
                        <td>
                            <?= e($se['feedback']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>