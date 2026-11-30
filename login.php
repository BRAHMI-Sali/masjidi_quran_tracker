<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

redirectIfLoggedIn();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter both your email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            $dest = $user['role'] === 'teacher' ? 'teacher/dashboard.php' : 'student/dashboard.php';
            header("Location: $dest");
            exit;
        } else {
            $error = 'Invalid email address or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Al-Mizan Quran Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="auth-wrapper">
    <div class="auth-card">
        <div style="text-align:center; margin-bottom:1.5rem;">
            <div style="font-size:2rem; color:var(--gold-accent);">۞</div>
            <h2 style="color:var(--emerald-dark); margin-top:0.25rem;">Al-Mizan Hifz Portal</h2>
            <p style="color:var(--text-muted); font-size:0.9rem;">Sign in to access your Halaqah dashboard</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="name@example.com">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>

        <div style="margin-top: 1.25rem; text-align: center; font-size: 0.88rem;">
            Don't have an account? <a href="register.php" style="color: var(--emerald-main); font-weight: 600;">Create
                an Account</a><br><br>
            <a href="index.php" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: none;">← Back to
                Home</a>
        </div>
    </div>
</body>

</html>