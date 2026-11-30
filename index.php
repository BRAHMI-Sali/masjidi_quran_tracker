<?php
require_once 'includes/auth.php';
redirectIfLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Al-Mizan Mosque — Quran Memorization & Hifz Platform</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="landing-hero">
    <header
        style="background: var(--emerald-dark); color: #fff; padding: 1.25rem 2rem; border-bottom: 3px solid var(--gold-accent);">
        <div
            style="max-width: 1140px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
            <div style="display:flex; align-items:center; gap:0.75rem;">
                <span style="color: var(--gold-accent); font-size: 1.5rem;">۞</span>
                <strong style="font-size: 1.2rem;">Al-Mizan Masjid Hifz Portal</strong>
            </div>
            <div style="display:flex; gap:0.65rem;">
                <a href="login.php" class="btn btn-outline btn-sm">Sign In</a>
                <a href="register.php" class="btn btn-gold btn-sm">Create Account</a>
            </div>
        </div>
    </header>

    <main style="max-width: 1140px; margin: 3rem auto; padding: 0 1.5rem; text-align: center;">
        <p class="arabic-text" style="color: var(--emerald-main); font-size: 1.8rem; margin-bottom: 0.75rem;">
            وَلَقَدْ يَسَّرْنَا الْقُرْآنَ لِلذِّكْرِ فَهَلْ مِن مُّدَّكِرٍ
        </p>
        <h1 style="font-size: 2.4rem; color: var(--emerald-dark); margin-bottom: 1rem;">
            Structured Quran Memorization & Revision Tracking
        </h1>
        <p style="max-width: 680px; margin: 0 auto 2rem; color: var(--text-muted); font-size: 1.05rem;">
            A dedicated digital companion connecting mosque Hifz students and teachers across all 114 Surahs, 30 Juz,
            and 60 Hizbs with clear daily assignments and session logs.
        </p>
        <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
            <a href="register.php" class="btn btn-primary" style="padding: 0.85rem 2rem; font-size: 1rem;">Create New
                Account</a>
            <a href="login.php" class="btn btn-outline-dark" style="padding: 0.85rem 2rem; font-size: 1rem;">Sign In to
                Portal</a>
        </div>

        <div class="grid-4" style="margin-top: 3.5rem; text-align: left;">
            <div class="stat-card">
                <div class="stat-label">Complete Mushaf Structure</div>
                <div class="stat-value">114 Surahs</div>
                <div class="stat-sub">30 Juz • 60 Hizbs • 6,236 Ayahs</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Clear Milestones</div>
                <div class="stat-value">Live Position</div>
                <div class="stat-sub">Track exact Surah, Ayah, Hizb & Juz</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Guided Preparation</div>
                <div class="stat-value">Next Session</div>
                <div class="stat-sub">New Hifz & Muraja'ah targets</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Teacher Oversight</div>
                <div class="stat-value">Halaqah Sync</div>
                <div class="stat-sub">Instant session grading & feedback</div>
            </div>
        </div>
    </main>

    <footer
        style="text-align: center; padding: 1.5rem; color: var(--text-muted); font-size: 0.85rem; border-top: 1px solid var(--border-color);">
        Al-Mizan Mosque Educational Platform • Built for Hifz & Tajweed Excellence
    </footer>
</body>

</html>