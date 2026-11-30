<?php
define('TOTAL_QURAN_AYAHS', 6236); // Standard Kufan/Hafs total Ayahs

function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function calculateProgressPercentage(int $totalAyahsMemorized): float
{
    $pct = ($totalAyahsMemorized / TOTAL_QURAN_AYAHS) * 100;
    return min(100, round($pct, 2));
}

function getBadgeClass(string $status): string
{
    return match ($status) {
        'Excellent', 'Excelling', 'Reviewed', 'Completed' => 'badge-success',
        'Good', 'On Track', 'Pending' => 'badge-warning',
        'Needs Revision' => 'badge-danger',
        default => 'badge-neutral'
    };
}

function getAllSurahs(PDO $pdo): array
{
    return $pdo->query("SELECT * FROM surahs ORDER BY id ASC")->fetchAll();
}

function getStudentProfile(PDO $pdo, int $userId): ?array
{
    $stmt = $pdo->prepare("
        SELECT s.*, u.full_name, u.email, u.phone, 
               su.name_english AS current_surah_en, su.name_arabic AS current_surah_ar, su.total_ayahs AS current_surah_total,
               tu.full_name AS teacher_name, t.halaqah_name
        FROM students s
        JOIN users u ON s.user_id = u.id
        JOIN surahs su ON s.current_surah_id = su.id
        JOIN teachers t ON s.teacher_id = t.id
        JOIN users tu ON t.user_id = tu.id
        WHERE s.user_id = ?
    ");
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: null;
}

function getTeacherProfile(PDO $pdo, int $userId): ?array
{
    $stmt = $pdo->prepare("
        SELECT t.*, u.full_name, u.email, u.phone
        FROM teachers t
        JOIN users u ON t.user_id = u.id
        WHERE t.user_id = ?
    ");
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: null;
}
