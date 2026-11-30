<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireRole(string $role): void
{
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== $role) {
        header("Location: ../login.php");
        exit;
    }
}

function redirectIfLoggedIn(): void
{
    if (isset($_SESSION['user_id'])) {
        $dest = $_SESSION['role'] === 'teacher' ? 'teacher/dashboard.php' : 'student/dashboard.php';
        header("Location: $dest");
        exit;
    }
}