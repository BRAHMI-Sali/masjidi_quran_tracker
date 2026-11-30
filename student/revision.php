<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('student');
$student = getStudentProfile($pdo, $_SESSION['user_id']);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_reviewed_id'])) {
    $taskId = (int) $_POST['mark_reviewed_id'];
    $upd = $pdo->prepare("UPDATE revision_tasks SET status = 'Reviewed', reviewed_at = CURDATE() WHERE id = ? AND student_id = ?");
    $upd->execute([$taskId, $student['id']]);
    $message = 'Revision portion marked as reviewed.';
}

$stmt = $pdo->prepare("
    SELECT rt.*, s.name_english, s.name_arabic
    FROM revision_tasks rt
    JOIN surahs s ON rt.surah_id = s.id
    WHERE rt.student_id = ?
    ORDER BY FIELD(rt.status, 'Needs Revision', 'Reviewed'), rt.due_date ASC
");
$stmt->execute([$student['id']]);
$tasks = $stmt->fetchAll();

$pageTitle = 'Revision Tracking (Muraja\'ah)';
require_once '../includes/header.php';
?>

<?php if ($message): ?>
    <div class="alert alert-success">
        <?= e($message) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Assigned & Past Revision Portions</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Surah</th>
                    <th>Ayah Range</th>
                    <th>Target Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $t): ?>
                    <tr>
                        <td><strong>
                                <?= e($t['name_english']) ?>
                            </strong> (
                            <?= e($t['name_arabic']) ?>)
                        </td>
                        <td>Ayahs
                            <?= e($t['ayah_range']) ?>
                        </td>
                        <td>
                            <?= date('M j, Y', strtotime($t['due_date'])) ?>
                        </td>
                        <td><span class="badge <?= getBadgeClass($t['status']) ?>">
                                <?= e($t['status']) ?>
                            </span></td>
                        <td>
                            <?php if ($t['status'] === 'Needs Revision'): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="mark_reviewed_id" value="<?= (int) $t['id'] ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">Mark as Reviewed</button>
                                </form>
                            <?php else: ?>
                                <span style="font-size:0.82rem; color:var(--text-muted);">Reviewed on
                                    <?= e($t['reviewed_at']) ?>
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>