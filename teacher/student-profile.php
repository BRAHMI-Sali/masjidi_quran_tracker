<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('teacher');
$teacher = getTeacherProfile($pdo, $_SESSION['user_id']);
$studentId = (int)($_GET['id'] ?? 0);

// Handle Adding a Teacher Note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['teacher_note'])) {
    $note = trim($_POST['teacher_note']);
    if ($note !== '') {
        $ins = $pdo->prepare("INSERT INTO teacher_notes (student_id, teacher_id, note) VALUES (?, ?, ?)");
        $ins->execute([$studentId, $teacher['id'], $note]);
        header("Location: student-profile.php?id=$studentId&saved=1");
        exit;
    }
}

$stmt = $pdo->prepare("
    SELECT s.*, u.full_name, u.email, u.phone, su.name_english AS current_surah_en, su.name_arabic AS current_surah_ar
    FROM students s
    JOIN users u ON s.user_id = u.id
    JOIN surahs su ON s.current_surah_id = su.id
    WHERE s.id = ? AND s.teacher_id = ?
");
$stmt->execute([$studentId, $teacher['id']]);
$student = $stmt->fetch();

if (!$student) {
    die("Student not found.");
}

// Completed Surahs/Portions
$progStmt = $pdo->prepare("
    SELECT mp.*, s.name_english 
    FROM memorization_progress mp 
    JOIN surahs s ON mp.surah_id = s.id 
    WHERE mp.student_id = ? ORDER BY mp.date_memorized DESC
");
$progStmt->execute([$studentId]);
$progressLogs = $progStmt->fetchAll();

// Revisions
$revStmt = $pdo->prepare("
    SELECT rt.*, s.name_english 
    FROM revision_tasks rt 
    JOIN surahs s ON rt.surah_id = s.id 
    WHERE rt.student_id = ? ORDER BY rt.due_date ASC
");
$revStmt->execute([$studentId]);
$revisions = $revStmt->fetchAll();

// Notes
$noteStmt = $pdo->prepare("SELECT * FROM teacher_notes WHERE student_id = ? ORDER BY created_at DESC");
$noteStmt->execute([$studentId]);
$notes = $noteStmt->fetchAll();

$pageTitle = 'Student Profile: ' . $student['full_name'];
require_once '../includes/header.php';
?>

<?php if (isset($_GET['saved'])): ?>
    <div class="alert alert-success">Teacher observation saved.</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title" style="font-size:1.3rem;"><?= e($student['full_name']) ?></h2>
            <p style="font-size:0.88rem; color:var(--text-muted);"><?= e($student['email']) ?> • <?= e($student['phone'] ?: 'No phone') ?> • Level: <?= e($student['current_level']) ?></p>
        </div>
        <div style="display:flex; gap:0.5rem;">
            <a href="assign-preparation.php?student_id=<?= $studentId ?>" class="btn btn-primary btn-sm">Assign Next Session</a>
            <a href="session-manage.php?student_id=<?= $studentId ?>" class="btn btn-gold btn-sm">Record Session</a>
        </div>
    </div>

    <div class="grid-4" style="margin-bottom:0;">
        <div class="stat-card">
            <div class="stat-label">Current Surah & Ayah</div>
            <div class="stat-value"><?= e($student['current_surah_en']) ?> : <?= (int)$student['last_memorized_ayah'] ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Current Juz / Hizb</div>
            <div class="stat-value">Juz <?= (int)$student['current_juz'] ?> • Hizb <?= (int)$student['current_hizb'] ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Memorized</div>
            <div class="stat-value"><?= number_format((int)$student['total_ayahs_memorized']) ?> Ayahs</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Progress Standing</div>
            <div class="stat-value"><span class="badge <?= getBadgeClass($student['progress_status']) ?>"><?= e($student['progress_status']) ?></span></div>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Completed Portions & Sessions</h3></div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Surah</th>
                        <th>Ayahs</th>
                        <th>Quality</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($progressLogs as $log): ?>
                        <tr>
                            <td><?= date('M j, Y', strtotime($log['date_memorized'])) ?></td>
                            <td><?= e($log['name_english']) ?></td>
                            <td><?= (int)$log['ayah_start'] ?>–<?= (int)$log['ayah_end'] ?></td>
                            <td><span class="badge <?= getBadgeClass($log['performance']) ?>"><?= e($log['performance']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Portions Requiring Revision</h3></div>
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
                    <?php foreach ($revisions as $rev): ?>
                        <tr>
                            <td><?= e($rev['name_english']) ?></td>
                            <td><?= e($rev['ayah_range']) ?></td>
                            <td><span class="badge <?= getBadgeClass($rev['status']) ?>"><?= e($rev['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Teacher Observations & Private Notes</h3></div>
    <form method="POST" style="margin-bottom:1.25rem;">
        <div class="form-group">
            <textarea name="teacher_note" rows="2" placeholder="Write a note on Tajweed, consistency, or memorization speed..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Add Note</button>
    </form>

    <?php foreach ($notes as $n): ?>
        <div style="padding:0.85rem; background:var(--beige-bg); border-radius:8px; margin-bottom:0.65rem;">
            <p style="font-size:0.92rem;"><?= e($n['note']) ?></p>
            <span style="font-size:0.78rem; color:var(--text-muted);"><?= date('M j, Y g:i A', strtotime($n['created_at'])) ?></span>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once '../includes/footer.php'; ?>