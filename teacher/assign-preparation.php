<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('teacher');
$teacher = getTeacherProfile($pdo, $_SESSION['user_id']);
$surahs = getAllSurahs($pdo);
$selectedStudentId = (int)($_GET['student_id'] ?? 0);

$studentsStmt = $pdo->prepare("SELECT s.id, u.full_name, s.current_surah_id FROM students s JOIN users u ON s.user_id = u.id WHERE s.teacher_id = ?");
$studentsStmt->execute([$teacher['id']]);
$students = $studentsStmt->fetchAll();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int)$_POST['student_id'];
    $surahId = (int)$_POST['surah_id'];
    $ayahStart = (int)$_POST['ayah_start'];
    $ayahEnd = (int)$_POST['ayah_end'];
    $revisionPortion = trim($_POST['revision_portion'] ?? '');
    $sessionDatetime = $_POST['session_datetime'] ?? '';
    $instructions = trim($_POST['instructions'] ?? '');

    if ($studentId <= 0 || $surahId <= 0 || $ayahStart < 1 || $ayahEnd < $ayahStart || $sessionDatetime === '') {
        $error = 'Please verify the student, Surah, valid Ayah range, and session date/time.';
    } else {
        $ins = $pdo->prepare("
            INSERT INTO assignments (student_id, teacher_id, surah_id, ayah_start, ayah_end, revision_portion, session_datetime, instructions, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
        ");
        $ins->execute([$studentId, $teacher['id'], $surahId, $ayahStart, $ayahEnd, $revisionPortion, $sessionDatetime, $instructions]);

        // Also add to student's revision tracker if revision portion is specified
        if ($revisionPortion !== '') {
            $revIns = $pdo->prepare("INSERT INTO revision_tasks (student_id, surah_id, ayah_range, due_date, status) VALUES (?, ?, ?, DATE(?), 'Needs Revision')");
            $revIns->execute([$studentId, $surahId, $revisionPortion, $sessionDatetime]);
        }

        $success = 'Next session preparation assigned! It is now live on the student dashboard.';
    }
}

$pageTitle = 'Assign Next Session Preparation';
require_once '../includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="card">
    <div class="card-header"><h3 class="card-title">Create New Preparation Assignment</h3></div>
    <form method="POST" class="form-grid">
        <div class="form-group">
            <label for="student_id">Select Student</label>
            <select name="student_id" id="student_id" required>
                <?php foreach ($students as $st): ?>
                    <option value="<?= (int)$st['id'] ?>" <?= $st['id'] == $selectedStudentId ? 'selected' : '' ?>>
                        <?= e($st['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="surah_id">Select Surah (1–114)</label>
            <select name="surah_id" id="surah_id" required>
                <?php foreach ($surahs as $s): ?>
                    <option value="<?= (int)$s['id'] ?>" data-ayahs="<?= (int)$s['total_ayahs'] ?>">
                        <?= (int)$s['id'] ?>. <?= e($s['name_english']) ?> (<?= e($s['name_arabic']) ?>) — <?= (int)$s['total_ayahs'] ?> Ayahs
                    </option>
                <?php endforeach; ?>
            </select>
            <small id="ayah_hint" style="color:var(--text-muted); font-size:0.8rem;"></small>
        </div>

        <div class="form-group">
            <label for="ayah_start">Starting Ayah</label>
            <input type="number" name="ayah_start" id="ayah_start" min="1" value="1" required>
        </div>

        <div class="form-group">
            <label for="ayah_end">Ending Ayah</label>
            <input type="number" name="ayah_end" id="ayah_end" min="1" value="10" required>
        </div>

        <div class="form-group">
            <label for="revision_portion">Revision Portion (Muraja'ah)</label>
            <input type="text" name="revision_portion" id="revision_portion" placeholder="e.g., Surah An-Naba (1-40)" required>
        </div>

        <div class="form-group">
            <label for="session_datetime">Next Session Date & Time</label>
            <input type="datetime-local" name="session_datetime" id="session_datetime" required>
        </div>

        <div class="form-group full">
            <label for="instructions">Teacher Instructions & Tajweed Focus</label>
            <textarea name="instructions" id="instructions" rows="3" placeholder="Specific rules to focus on, listening recommendations..."></textarea>
        </div>

        <div class="form-group full">
            <button type="submit" class="btn btn-primary">Assign Preparation to Student</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>