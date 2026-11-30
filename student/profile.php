<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireRole('student');
$student = getStudentProfile($pdo, $_SESSION['user_id']);
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($fullName !== '') {
        $upd = $pdo->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
        $upd->execute([$fullName, $phone, $_SESSION['user_id']]);
        $_SESSION['full_name'] = $fullName;
        $student = getStudentProfile($pdo, $_SESSION['user_id']);
        $success = 'Profile updated successfully.';
    }
}

$pageTitle = 'Profile & Settings';
require_once '../includes/header.php';
?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Personal Information</h3></div>
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required value="<?= e($student['full_name']) ?>">
            </div>
            <div class="form-group">
                <label>Email Address (Read-only)</label>
                <input type="email" disabled value="<?= e($student['email']) ?>">
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?= e($student['phone']) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Halaqah Enrollment Details</h3></div>
        <p style="margin-bottom:0.75rem;"><strong>Assigned Teacher:</strong> <?= e($student['teacher_name']) ?></p>
        <p style="margin-bottom:0.75rem;"><strong>Halaqah Group:</strong> <?= e($student['halaqah_name']) ?></p>
        <p style="margin-bottom:0.75rem;"><strong>Current Track Level:</strong> <?= e($student['current_level']) ?></p>
        <p><strong>Standing:</strong> <span class="badge <?= getBadgeClass($student['progress_status']) ?>"><?= e($student['progress_status']) ?></span></p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>