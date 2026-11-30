<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('teacher');
$teacher = getTeacherProfile($pdo, $_SESSION['user_id']);
$surahs = getAllSurahs($pdo);
$selectedStudentId = (int)($_GET['student_id'] ?? 0);

$studentsStmt = $pdo->prepare("SELECT s.id, u.full_name FROM students s JOIN users u ON s.user_id = u.id WHERE s.teacher_id = ?");
$studentsStmt->execute([$teacher['id']]);
$students = $studentsStmt->fetchAll();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = (int)$_POST['student_id'];
    $surahId = (int)$_POST['surah_id'];
    $ayahStart = (int)$_POST['ayah_start'];
    $ayahEnd = (int)$_POST['ayah_end'];
    $prepCompleted = isset($_POST['prep_completed']) ? 1 : 0;
    $quality = $_POST['quality'] ?? 'Good';
    $mistakes = trim($_POST['mistakes'] ?? '');
    $feedback = trim($_POST['feedback'] ?? '');
    $nextPrepNotes = trim($_POST['next_prep'] ?? '');

    if ($studentId <= 0 || $surahId <= 0 || $ayahStart < 1 || $ayahEnd < $ayahStart) {
        $error = 'Please check the Surah and Ayah range.';
    } else {
        $pdo->beginTransaction();
        try {
            // 1. Insert Session Result
            $sessStmt = $pdo->prepare("
                INSERT INTO sessions (student_id, teacher_id, surah_id, ayah_start, ayah_end, prep_completed, quality, mistakes, feedback, session_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE())
            ");
            $sessStmt->execute([$studentId, $teacher['id'], $surahId, $ayahStart, $ayahEnd, $prepCompleted, $quality, $mistakes, $feedback]);

            // 2. Log into Memorization Progress History
            $progStmt = $pdo->prepare("
                INSERT INTO memorization_progress (student_id, surah_id, ayah_start, ayah_end, date_memorized, performance, teacher_feedback)
                VALUES (?, ?, ?, ?, CURDATE(), ?, ?)
            ");
            $progStmt->execute([$studentId, $surahId, $ayahStart, $ayahEnd, $quality, $feedback]);

            // 3. Mark any matching pending assignment as Completed
            $updAssign = $pdo->prepare("UPDATE assignments SET status = 'Completed' WHERE student_id = ? AND surah_id = ? AND status = 'Pending'");
            $updAssign->execute([$studentId, $surahId]);

            // 4. Automatically update Student's current Surah, Ayah, Juz, Hizb, and total memorized Ayahs
            $surahInfoStmt = $pdo->prepare("SELECT * FROM surahs WHERE id = ?");
            $surahInfoStmt->execute([$surahId]);
            $surahInfo = $surahInfoStmt->fetch();

            $newlyMemorizedCount = ($ayahEnd - $ayahStart) + 1;
            $newStatus = $quality === 'Needs Revision' ? 'Needs Revision' : ($quality === 'Excellent' ? 'Excelling' : 'On Track');

            // If student finished the last Ayah of this Surah, advance pointer to next Surah (if not Surah 114)
            $nextSurahId = $surahId;
            $nextLastAyah = $ayahEnd;
            if ($ayahEnd >= (int)$surahInfo['total_ayahs'] && $surahId < 114) {
                $nextSurahId = $surahId + 1;
                $nextLastAyah = 0;
                $nextSurahStmt = $pdo->prepare("SELECT juz_start, hizb_start FROM surahs WHERE id = ?");
                $nextSurahStmt->execute([$nextSurahId]);
                $nextSurahData = $nextSurahStmt->fetch();
                $juz = $nextSurahData['juz_start'];
                $hizb = $nextSurahData['hizb_start'];
            } else {
                $juz = $surahInfo['juz_start'];
                $hizb = $surahInfo['hizb_start'];
            }

            $updStudent = $pdo->prepare("
                UPDATE students 
                SET current_surah_id = ?,
                    last_memorized_ayah = ?,
                    current_juz = ?,
                    current_hizb = ?,
                    total_ayahs_memorized = LEAST(6236, total_ayahs_memorized + ?),
                    progress_status = ?
                WHERE id = ?
            ");
            $updStudent->execute([$nextSurahId, $nextLastAyah, $juz, $hizb, $newlyMemorizedCount, $newStatus, $studentId]);

            // 5. If quality needs revision, automatically queue a revision task
            if ($quality === 'Needs Revision') {
                $revIns = $pdo->prepare("INSERT INTO revision_tasks (student_id, surah_id, ayah_range, due_date, status) VALUES (?, ?, ?, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'Needs Revision')");
                $revIns->execute([$studentId, $surahId, "$ayahStart - $ayahEnd"]);
            }

            // 6. Optional quick follow-up assignment
            if ($nextPrepNotes !== '') {
                $nextAyahStart = ($ayahEnd < (int)$surahInfo['total_ayahs']) ? $ayahEnd + 1 : 1;
                $nextAyahEnd = min((int)$surahInfo['total_ayahs'], $nextAyahStart + 9);
                $quickAssign = $pdo->prepare("
                    INSERT INTO assignments (student_id, teacher_id, surah_id, ayah_start, ayah_end, revision_portion, session_datetime, instructions, status)
                    VALUES (?, ?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL 3 DAY), ?, 'Pending')
                ");
                $quickAssign->execute([$studentId, $teacher['id'], $nextSurahId, $nextAyahStart, $nextAyahEnd, $surahInfo['name_english'] . " ($ayahStart-$ayahEnd)", $nextPrepNotes]);
            }

            $pdo->commit();
            $success = 'Session recorded and student memorization progress automatically synchronized!';
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Failed to save session: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Record Session Results';
require_once '../includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="card">
    <div class="card-header"><h3 class="card-title">Evaluate & Save Student Session</h3></div>
    <form method="POST" class="form-grid">
        <div class="form-group">
            <label for="student_id">Student</label>
            <select name="student_id" id="student_id" required>
                <?php foreach ($students as $st): ?>
                    <option value="<?= (int)$st['id'] ?>" <?= $st['id'] == $selectedStudentId ? 'selected' : '' ?>>
                        <?= e($st['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="surah_id">Surah Recited</label>
            <select name="surah_id" id="surah_id" required>
                <?php foreach ($surahs as $s): ?>
                    <option value="<?= (int)$s['id'] ?>" data-ayahs="<?= (int)$s['total_ayahs'] ?>">
                        <?= (int)$s['id'] ?>. <?= e($s['name_english']) ?> (<?= e($s['name_arabic']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <small id="ayah_hint" style="color:var(--text-muted); font-size:0.8rem;"></small>
        </div>

        <div class="form-group">
            <label for="ayah_start">From Ayah</label>
            <input type="number" name="ayah_start" id="ayah_start" min="1" value="1" required>
        </div>

        <div class="form-group">
            <label for="ayah_end">To Ayah</label>
            <input type="number" name="ayah_end" id="ayah_end" min="1" value="10" required>
        </div>

        <div class="form-group">
            <label for="quality">Memorization Quality</label>
            <select name="quality" id="quality" required>
                <option value="Excellent">Excellent (Mutqin)</option>
                <option value="Good" selected>Good (Jayyid)</option>
                <option value="Needs Revision">Needs Revision (I'adah)</option>
            </select>
        </div>

        <div class="form-group" style="display:flex; align-items:center; padding-top:1.5rem;">
            <label style="display:flex; align-items:center; gap:0.5rem; cursor:pointer;">
                <input type="checkbox" name="prep_completed" value="1" checked style="width:auto;">
                Completed Assigned Preparation
            </label>
        </div>

        <div class="form-group">
            <label for="mistakes">Mistakes or Tajweed Difficulties</label>
            <textarea name="mistakes" id="mistakes" rows="2" placeholder="Note specific Ayahs or pronunciation rules..."></textarea>
        </div>

        <div class="form-group">
            <label for="feedback">Teacher Feedback (Visible to Student)</label>
            <textarea name="feedback" id="feedback" rows="2" placeholder="Encouragement and actionable advice..." required></textarea>
        </div>

        <div class="form-group full">
            <label for="next_prep">Quick Next Session Instructions (Optional — auto-creates next assignment)</label>
            <input type="text" name="next_prep" id="next_prep" placeholder="e.g., Continue next 10 Ayahs and revise today's portion">
        </div>

        <div class="form-group full">
            <button type="submit" class="btn btn-primary">Save Session & Update Student Progress</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>