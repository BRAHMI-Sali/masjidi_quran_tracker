<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

redirectIfLoggedIn();
$error = '';

// Fetch available teachers so new students can pick their Halaqah
$teachers = $pdo->query("
    SELECT t.id, u.full_name, t.halaqah_name 
    FROM teachers t 
    JOIN users u ON t.user_id = u.id
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName  = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $role      = $_POST['role'] ?? 'student';
    $teacherId = (int)($_POST['teacher_id'] ?? 0);

    if ($fullName === '' || $email === '' || strlen($password) < 6) {
        $error = 'Please fill all required fields (password must be at least 6 characters).';
    } elseif (!in_array($role, ['student', 'teacher'], true)) {
        $error = 'Invalid role selected.';
    } else {
        // Check if email already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $pdo->beginTransaction();
            try {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insUser = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role, phone) VALUES (?, ?, ?, ?, ?)");
                $insUser->execute([$fullName, $email, $hash, $role, $phone]);
                $newUserId = (int)$pdo->lastInsertId();

                if ($role === 'teacher') {
                    $insTeacher = $pdo->prepare("INSERT INTO teachers (user_id, specialization, halaqah_name) VALUES (?, 'Hifz & Tajweed', 'New Halaqah')");
                    $insTeacher->execute([$newUserId]);
                } else {
                    if ($teacherId <= 0 && !empty($teachers)) {
                        $teacherId = (int)$teachers[0]['id'];
                    }
                    $insStudent = $pdo->prepare("INSERT INTO students (user_id, teacher_id, current_level, current_surah_id, last_memorized_ayah, current_juz, current_hizb, total_ayahs_memorized, progress_status) VALUES (?, ?, 'Beginner', 114, 0, 30, 60, 0, 'On Track')");
                    $insStudent->execute([$newUserId, $teacherId]);
                }

                $pdo->commit();

                // Log the user in immediately
                $_SESSION['user_id']   = $newUserId;
                $_SESSION['full_name'] = $fullName;
                $_SESSION['role']      = $role;

                $dest = $role === 'teacher' ? 'teacher/dashboard.php' : 'student/dashboard.php';
                header("Location: $dest");
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Registration failed: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — Al-Mizan Quran Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-wrapper">
    <div class="auth-card" style="max-width: 480px;">
        <div style="text-align:center; margin-bottom:1.5rem;">
            <div style="font-size:2rem; color:var(--gold-accent);">۞</div>
            <h2 style="color:var(--emerald-dark); margin-top:0.25rem;">Create Halaqah Account</h2>
            <p style="color:var(--text-muted); font-size:0.9rem;">Register as a Student or Teacher</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required placeholder="e.g., Bilal Ahmed">
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="name@example.com">
            </div>
            <div class="form-group">
                <label for="phone">Phone Number (Optional)</label>
                <input type="text" id="phone" name="phone" placeholder="+213 ...">
            </div>
            <div class="form-group">
                <label for="role">I am a...</label>
                <select id="role" name="role" onchange="document.getElementById('teacherSelectGroup').style.display = this.value === 'student' ? 'block' : 'none';">
                    <option value="student">Student</option>
                    <option value="teacher">Teacher (Sheikh / Ustadh)</option>
                </select>
            </div>
            <div class="form-group" id="teacherSelectGroup">
                <label for="teacher_id">Assign to Teacher / Halaqah</label>
                <select id="teacher_id" name="teacher_id">
                    <?php foreach ($teachers as $t): ?>
                        <option value="<?= (int)$t['id'] ?>">
                            <?= e($t['full_name']) ?> — <?= e($t['halaqah_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="password">Password (min. 6 characters)</label>
                <input type="password" id="password" name="password" required minlength="6" placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>

        <div style="margin-top: 1.25rem; text-align: center; font-size: 0.88rem;">
            Already have an account? <a href="login.php" style="color: var(--emerald-main); font-weight: 600;">Log In</a>
        </div>
    </div>
</body>
</html>