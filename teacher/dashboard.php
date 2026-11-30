<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('teacher');
$teacher = getTeacherProfile($pdo, $_SESSION['user_id']);

// Fetch Teacher's Students with Last & Next Session dates
$stmt = $pdo->prepare("
    SELECT s.*, u.full_name, su.name_english AS current_surah_en,
           (SELECT MAX(session_date) FROM sessions WHERE student_id = s.id) AS last_session,
           (SELECT MIN(session_datetime) FROM assignments WHERE student_id = s.id AND status = 'Pending') AS next_session
    FROM students s
    JOIN users u ON s.user_id = u.id
    JOIN surahs su ON s.current_surah_id = su.id
    WHERE s.teacher_id = ?
    ORDER BY u.full_name ASC
");
$stmt->execute([$teacher['id']]);
$students = $stmt->fetchAll();

$totalStudents = count($students);
$needsRevisionCount = count(array_filter($students, fn($st) => $st['progress_status'] === 'Needs Revision'));

$pageTitle = 'Teacher Dashboard';
require_once '../includes/header.php';
?>

<div class="geometric-banner">
    <h2 style="font-size:1.45rem;">Welcome, <?= e($teacher['full_name']) ?></h2>
    <p style="color:#d4e5df; font-size:0.92rem;"><?= e($teacher['halaqah_name']) ?> • <?= e($teacher['specialization']) ?></p>
</div>

<div class="grid-4">
    <div class="stat-card">
        <div class="stat-label">Total Students</div>
        <div class="stat-value"><?= $totalStudents ?></div>
        <div class="stat-sub">Active in your Halaqah</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Needs Revision</div>
        <div class="stat-value"><?= $needsRevisionCount ?></div>
        <div class="stat-sub">Students requiring follow-up</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Quick Action</div>
        <div style="margin-top:0.5rem;"><a href="assign-preparation.php" class="btn btn-primary btn-sm btn-block">+ Assign Preparation</a></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Session Evaluation</div>
        <div style="margin-top:0.5rem;"><a href="session-manage.php" class="btn btn-gold btn-sm btn-block">Record Session Result</a></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Halaqah Students Overview</h3>
        <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
            <input type="text" id="studentSearch" placeholder="Search student name..." style="width:210px; padding:0.45rem 0.75rem;">
            <select id="statusFilter" style="width:170px; padding:0.45rem 0.75rem;">
                <option value="ALL">All Statuses</option>
                <option value="Excelling">Excelling</option>
                <option value="On Track">On Track</option>
                <option value="Needs Revision">Needs Revision</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table id="studentsTable">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Current Surah & Ayah</th>
                    <th>Hizb / Juz</th>
                    <th>Progress</th>
                    <th>Last Session</th>
                    <th>Next Session</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $st): 
                    $pct = calculateProgressPercentage((int)$st['total_ayahs_memorized']);
                ?>
                    <tr data-name="<?= strtolower(e($st['full_name'])) ?>" data-status="<?= e($st['progress_status']) ?>">
                        <td><strong><?= e($st['full_name']) ?></strong></td>
                        <td><?= e($st['current_surah_en']) ?> (Ayah <?= (int)$st['last_memorized_ayah'] ?>)</td>
                        <td>Hizb <?= (int)$st['current_hizb'] ?> • Juz <?= (int)$st['current_juz'] ?></td>
                        <td style="min-width:130px;">
                            <div style="font-size:0.8rem; font-weight:600;"><?= $pct ?>%</div>
                            <div class="progress-bar"><div class="progress-fill" style="width:<?= max(3, $pct) ?>%;"></div></div>
                        </td>
                        <td><?= $st['last_session'] ? date('M j, Y', strtotime($st['last_session'])) : '—' ?></td>
                        <td><?= $st['next_session'] ? date('M j, g:i A', strtotime($st['next_session'])) : 'Unscheduled' ?></td>
                        <td><span class="badge <?= getBadgeClass($st['progress_status']) ?>"><?= e($st['progress_status']) ?></span></td>
                        <td>
                            <a href="student-profile.php?id=<?= (int)$st['id'] ?>" class="btn btn-outline-dark btn-sm">Profile</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>