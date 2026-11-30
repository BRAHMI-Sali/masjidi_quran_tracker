CREATE DATABASE IF NOT EXISTS quran_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quran_tracker;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher') NOT NULL,
    phone VARCHAR(30) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Teachers Table
CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    specialization VARCHAR(120) DEFAULT 'Hifz & Tajweed',
    halaqah_name VARCHAR(100) DEFAULT 'Al-Noor Halaqah',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Surahs Reference Table (All 114 Surahs)
CREATE TABLE surahs (
    id INT PRIMARY KEY,
    name_arabic VARCHAR(100) NOT NULL,
    name_english VARCHAR(100) NOT NULL,
    total_ayahs INT NOT NULL,
    juz_start INT NOT NULL,
    hizb_start INT NOT NULL
);

-- Students Table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    teacher_id INT NOT NULL,
    current_level ENUM('Beginner', 'Intermediate', 'Advanced', 'Hafiz Track') DEFAULT 'Beginner',
    current_surah_id INT DEFAULT 114,
    last_memorized_ayah INT DEFAULT 0,
    current_juz INT DEFAULT 30,
    current_hizb INT DEFAULT 60,
    total_ayahs_memorized INT DEFAULT 0,
    progress_status ENUM('On Track', 'Needs Revision', 'Excelling') DEFAULT 'On Track',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE RESTRICT,
    FOREIGN KEY (current_surah_id) REFERENCES surahs(id)
);

-- Memorization Progress / History Table
CREATE TABLE memorization_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    surah_id INT NOT NULL,
    ayah_start INT NOT NULL,
    ayah_end INT NOT NULL,
    date_memorized DATE NOT NULL,
    performance ENUM('Excellent', 'Good', 'Needs Revision') DEFAULT 'Good',
    teacher_feedback TEXT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (surah_id) REFERENCES surahs(id)
);

-- Next Session Assignments Table
CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    teacher_id INT NOT NULL,
    surah_id INT NOT NULL,
    ayah_start INT NOT NULL,
    ayah_end INT NOT NULL,
    revision_portion VARCHAR(255) NOT NULL,
    session_datetime DATETIME NOT NULL,
    instructions TEXT NULL,
    status ENUM('Pending', 'Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (surah_id) REFERENCES surahs(id)
);

-- Recorded Sessions Table
CREATE TABLE sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    teacher_id INT NOT NULL,
    assignment_id INT NULL,
    surah_id INT NOT NULL,
    ayah_start INT NOT NULL,
    ayah_end INT NOT NULL,
    prep_completed TINYINT(1) DEFAULT 1,
    quality ENUM('Excellent', 'Good', 'Needs Revision') NOT NULL,
    mistakes TEXT NULL,
    feedback TEXT NULL,
    session_date DATE NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (surah_id) REFERENCES surahs(id)
);

-- Revision Tasks Table
CREATE TABLE revision_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    surah_id INT NOT NULL,
    ayah_range VARCHAR(50) NOT NULL,
    due_date DATE NOT NULL,
    status ENUM('Needs Revision', 'Reviewed') DEFAULT 'Needs Revision',
    reviewed_at DATE NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (surah_id) REFERENCES surahs(id)
);

-- Teacher Notes Table
CREATE TABLE teacher_notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    teacher_id INT NOT NULL,
    note TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
);

-- Insert All 114 Surahs
INSERT INTO surahs (id, name_arabic, name_english, total_ayahs, juz_start, hizb_start) VALUES
(1, 'الفاتحة', 'Al-Fatihah', 7, 1, 1),
(2, 'البقرة', 'Al-Baqarah', 286, 1, 1),
(3, 'آل عمران', 'Aal-E-Imran', 200, 3, 5),
(4, 'النساء', 'An-Nisa', 176, 4, 8),
(5, 'المائدة', 'Al-Maidah', 120, 6, 11),
(6, 'الأنعام', 'Al-Anam', 165, 7, 13),
(7, 'الأعراف', 'Al-Araf', 206, 8, 16),
(8, 'الأنفال', 'Al-Anfal', 75, 9, 18),
(9, 'التوبة', 'At-Tawbah', 129, 10, 19),
(10, 'يونس', 'Yunus', 109, 11, 21),
(11, 'هود', 'Hud', 123, 11, 22),
(12, 'يوسف', 'Yusuf', 111, 12, 24),
(13, 'الرعد', 'Ar-Rad', 43, 13, 25),
(14, 'إبراهيم', 'Ibrahim', 52, 13, 26),
(15, 'الحجر', 'Al-Hijr', 99, 14, 27),
(16, 'النحل', 'An-Nahl', 128, 14, 27),
(17, 'الإسراء', 'Al-Isra', 111, 15, 29),
(18, 'الكهف', 'Al-Kahf', 110, 15, 30),
(19, 'مريم', 'Maryam', 98, 16, 31),
(20, 'طه', 'Ta-Ha', 135, 16, 32),
(21, 'الأنبياء', 'Al-Anbiya', 112, 17, 33),
(22, 'الحج', 'Al-Hajj', 78, 17, 34),
(23, 'المؤمنون', 'Al-Muminun', 118, 18, 35),
(24, 'النور', 'An-Nur', 64, 18, 36),
(25, 'الفرقان', 'Al-Furqan', 77, 18, 36),
(26, 'الشعراء', 'Ash-Shuara', 227, 19, 37),
(27, 'النمل', 'An-Naml', 93, 19, 38),
(28, 'القصص', 'Al-Qasas', 88, 20, 39),
(29, 'العنكبوت', 'Al-Ankabut', 69, 20, 40),
(30, 'الروم', 'Ar-Rum', 60, 21, 41),
(31, 'لقمان', 'Luqman', 34, 21, 41),
(32, 'السجدة', 'As-Sajdah', 30, 21, 42),
(33, 'الأحزاب', 'Al-Ahzab', 73, 21, 42),
(34, 'سبأ', 'Saba', 54, 22, 43),
(35, 'فاطر', 'Fatir', 45, 22, 44),
(36, 'يس', 'Ya-Sin', 83, 22, 44),
(37, 'الصافات', 'As-Saffat', 182, 23, 45),
(38, 'ص', 'Sad', 88, 23, 46),
(39, 'الزمر', 'Az-Zumar', 75, 23, 46),
(40, 'غافر', 'Ghafir', 85, 24, 47),
(41, 'فصلت', 'Fussilat', 54, 24, 48),
(42, 'الشورى', 'Ash-Shura', 53, 25, 49),
(43, 'الزخرف', 'Az-Zukhruf', 89, 25, 49),
(44, 'الدخان', 'Ad-Dukhan', 59, 25, 50),
(45, 'الجاثية', 'Al-Jathiyah', 37, 25, 50),
(46, 'الأحقاف', 'Al-Ahqaf', 35, 26, 51),
(47, 'محمد', 'Muhammad', 38, 26, 51),
(48, 'الفتح', 'Al-Fath', 29, 26, 52),
(49, 'الحجرات', 'Al-Hujurat', 18, 26, 52),
(50, 'ق', 'Qaf', 45, 26, 52),
(51, 'الذاريات', 'Adh-Dhariyat', 60, 26, 52),
(52, 'الطور', 'At-Tur', 49, 27, 53),
(53, 'النجم', 'An-Najm', 62, 27, 53),
(54, 'القمر', 'Al-Qamar', 55, 27, 53),
(55, 'الرحمن', 'Ar-Rahman', 78, 27, 54),
(56, 'الواقعة', 'Al-Waqiah', 96, 27, 54),
(57, 'الحديد', 'Al-Hadid', 29, 27, 54),
(58, 'المجادلة', 'Al-Mujadila', 22, 28, 55),
(59, 'الحشر', 'Al-Hashr', 24, 28, 55),
(60, 'الممتحنة', 'Al-Mumtahanah', 13, 28, 55),
(61, 'الصف', 'As-Saff', 14, 28, 56),
(62, 'الجمعة', 'Al-Jumuah', 11, 28, 56),
(63, 'المنافقون', 'Al-Munafiqun', 11, 28, 56),
(64, 'التغابن', 'At-Taghabun', 18, 28, 56),
(65, 'الطلاق', 'At-Talaq', 12, 28, 56),
(66, 'التحريم', 'At-Tahrim', 12, 28, 56),
(67, 'الملك', 'Al-Mulk', 30, 29, 57),
(68, 'القلم', 'Al-Qalam', 52, 29, 57),
(69, 'الحاقة', 'Al-Haqqah', 52, 29, 57),
(70, 'المعارج', 'Al-Maarij', 44, 29, 57),
(71, 'نوح', 'Nuh', 28, 29, 58),
(72, 'الجن', 'Al-Jinn', 28, 29, 58),
(73, 'المزمل', 'Al-Muzzammil', 20, 29, 58),
(74, 'المدثر', 'Al-Muddaththir', 56, 29, 58),
(75, 'القيامة', 'Al-Qiyamah', 40, 29, 58),
(76, 'الإنسان', 'Al-Insan', 31, 29, 58),
(77, 'المرسلات', 'Al-Mursalat', 50, 29, 58),
(78, 'النبأ', 'An-Naba', 40, 30, 59),
(79, 'النازعات', 'An-Naziat', 46, 30, 59),
(80, 'عبس', 'Abasa', 42, 30, 59),
(81, 'التكوير', 'At-Takwir', 29, 30, 59),
(82, 'الانفطار', 'Al-Infitar', 19, 30, 59),
(83, 'المطففين', 'Al-Mutaffifin', 36, 30, 59),
(84, 'الانشقاق', 'Al-Inshiqaq', 25, 30, 59),
(85, 'البروج', 'Al-Buruj', 22, 30, 60),
(86, 'الطارق', 'At-Tariq', 17, 30, 60),
(87, 'الأعلى', 'Al-Ala', 19, 30, 60),
(88, 'الغاشية', 'Al-Ghashiyah', 26, 30, 60),
(89, 'الفجر', 'Al-Fajr', 30, 30, 60),
(90, 'البلد', 'Al-Balad', 20, 30, 60),
(91, 'الشمس', 'Ash-Shams', 15, 30, 60),
(92, 'الليل', 'Al-Layl', 21, 30, 60),
(93, 'الضحى', 'Ad-Duha', 11, 30, 60),
(94, 'الشرح', 'Ash-Sharh', 8, 30, 60),
(95, 'التين', 'At-Tin', 8, 30, 60),
(96, 'العلق', 'Al-Alaq', 19, 30, 60),
(97, 'القدر', 'Al-Qadr', 5, 30, 60),
(98, 'البينة', 'Al-Bayyinah', 8, 30, 60),
(99, 'الزلزلة', 'Az-Zalzalah', 8, 30, 60),
(100, 'العاديات', 'Al-Adiyat', 11, 30, 60),
(101, 'القارعة', 'Al-Qariah', 11, 30, 60),
(102, 'التكاثر', 'At-Takathur', 8, 30, 60),
(103, 'العصر', 'Al-Asr', 3, 30, 60),
(104, 'الهمزة', 'Al-Humazah', 9, 30, 60),
(105, 'الفيل', 'Al-Fil', 5, 30, 60),
(106, 'قريش', 'Quraysh', 4, 30, 60),
(107, 'الماعون', 'Al-Maun', 7, 30, 60),
(108, 'الكوثر', 'Al-Kawthar', 3, 30, 60),
(109, 'الكافرون', 'Al-Kafirun', 6, 30, 60),
(110, 'النصر', 'An-Nasr', 3, 30, 60),
(111, 'المسد', 'Al-Masad', 5, 30, 60),
(112, 'الإخلاص', 'Al-Ikhlas', 4, 30, 60),
(113, 'الفلق', 'Al-Falaq', 5, 30, 60),
(114, 'الناس', 'An-Nas', 6, 30, 60);

-- Demo Seed Data (Password for all demo users: password123)
INSERT INTO users (id, full_name, email, password_hash, role, phone) VALUES
(1, 'Sheikh Tariq Al-Mansoor', 'teacher@masjid.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', '+1 555-0101'),
(2, 'Yusuf Ibrahim', 'yusuf@masjid.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', '+1 555-0102'),
(3, 'Amina Zahra', 'amina@masjid.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', '+1 555-0103');

INSERT INTO teachers (id, user_id, specialization, halaqah_name) VALUES
(1, 1, 'Hifz & Hafs an Asim', 'Al-Huda Halaqah');

INSERT INTO students (id, user_id, teacher_id, current_level, current_surah_id, last_memorized_ayah, current_juz, current_hizb, total_ayahs_memorized, progress_status) VALUES
(1, 2, 1, 'Intermediate', 78, 20, 30, 59, 412, 'On Track'),
(2, 3, 1, 'Advanced', 67, 30, 29, 57, 945, 'Excelling');

INSERT INTO memorization_progress (student_id, surah_id, ayah_start, ayah_end, date_memorized, performance, teacher_feedback) VALUES
(1, 79, 1, 46, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'Excellent', 'Strong Makharij and smooth rhythm.'),
(1, 78, 1, 20, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Good', 'Review Ghunnah rules on Ayahs 12-16.'),
(2, 67, 1, 30, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Excellent', 'Flawless recitation of Surah Al-Mulk.');

INSERT INTO assignments (student_id, teacher_id, surah_id, ayah_start, ayah_end, revision_portion, session_datetime, instructions, status) VALUES
(1, 1, 78, 21, 40, 'Surah An-Naziat (1-46) & Surah Abasa (1-42)', DATE_ADD(NOW(), INTERVAL 2 DAY), 'Listen to Sheikh Al-Husary 3 times before memorizing. Focus on Madd.', 'Pending'),
(2, 1, 68, 1, 25, 'Surah Al-Mulk (1-30)', DATE_ADD(NOW(), INTERVAL 3 DAY), 'Pay close attention to Qalqalah letters.', 'Pending');

INSERT INTO sessions (student_id, teacher_id, surah_id, ayah_start, ayah_end, prep_completed, quality, mistakes, feedback, session_date) VALUES
(1, 1, 78, 1, 20, 1, 'Good', 'Slight hesitation on Ayah 14.', 'Great effort overall. Keep practicing daily.', DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(2, 1, 67, 1, 30, 1, 'Excellent', 'None.', 'Ready to begin Surah Al-Qalam.', DATE_SUB(CURDATE(), INTERVAL 2 DAY));

INSERT INTO revision_tasks (student_id, surah_id, ayah_range, due_date, status, reviewed_at) VALUES
(1, 79, '1 - 46', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'Needs Revision', NULL),
(1, 80, '1 - 42', DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Reviewed', DATE_SUB(CURDATE(), INTERVAL 4 DAY)),
(2, 67, '1 - 30', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'Needs Revision', NULL);

INSERT INTO teacher_notes (student_id, teacher_id, note) VALUES
(1, 1, 'Yusuf shows strong consistency in morning sessions. Needs gentle reminders for Tajweed elongation.'),
(2, 1, 'Amina is progressing ahead of schedule; consider increasing daily Ayah target.');