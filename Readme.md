# Al-Mizan – Quran Memorization & Progress Tracker

Al-Mizan is a web application designed to help mosques manage and track students' Quran memorization (*Hifz*) and revision (*Muraja'ah*).

In many Quran learning circles (*Halaqat*), teachers still rely on notebooks and paper sheets to keep track of students' progress. This can make it difficult to remember each student's memorization level, assign new portions, and follow up on previous lessons.

Al-Mizan aims to make this process easier by bringing everything into one place. Students can follow their memorization journey, know exactly what they need to prepare for their next session, and keep track of their progress over time. Teachers, on the other hand, can manage their students, assign portions, evaluate recitations, and monitor each student's development through a single dashboard.

## Features

### Student Dashboard

Students have access to a personal dashboard where they can follow their Quran learning progress.

- **Memorization Progress:** View the current Surah, last memorized Ayah, Juz (out of 30), and Hizb (out of 60).
- **Next Session:** See the portion assigned by the teacher, including the Surah, Ayah range, session date, and time.
- **Revision Tasks:** Keep track of previously memorized portions that need to be revised.
- **Memorization History:** Review completed portions, session dates, teacher feedback, and performance ratings.
- **Tajweed Notes:** Check specific notes and corrections left by the teacher.

### Teacher Dashboard

Teachers get a centralized space to manage their Halaqah and follow the progress of their students.

- **Student Overview:** View all students in one searchable table, with their current progress, Surah, Hizb, and upcoming sessions.
- **Student Profiles:** Access individual student records, including memorization history, revision tasks, and private teacher observations.
- **Portion Assignment:** Assign new memorization portions by selecting a Surah and Ayah range. The application validates the selected range against the actual number of Ayahs in that Surah.
- **Session Management:** Schedule upcoming sessions and attach revision tasks and Tajweed notes.
- **Session Evaluation:** Record the student's recitation performance using three ratings: Excellent, Good, or Needs Revision.
- **Automatic Progress Updates:** Once a session is saved, the student's memorization progress is updated automatically, and revision tasks are added when needed.

## Technologies Used

The project is built using standard web technologies, keeping the application lightweight and straightforward.

| Part | Technology |
|---|---|
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Backend | PHP 8+ |
| Database | MySQL / MariaDB |
| Database Access | PDO with prepared statements |
| Authentication | PHP sessions and role-based access control |

## Project Structure

```text
masjidi/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
│
├── config/
│   └── database.php
│
├── database/
│   └── schema.sql
│
├── includes/
│   ├── auth.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
│
├── student/
│   ├── Dashboard and student pages
│
├── teacher/
│   ├── Dashboard and teacher pages
│
├── index.php
├── login.php
├── register.php
└── logout.php
```

### Main Directories

- `assets/`: Contains the stylesheets and JavaScript used throughout the application.
- `config/`: Handles the database connection.
- `database/`: Contains the SQL file used to create and initialize the database.
- `includes/`: Holds shared files for authentication, database queries, calculations, and page layouts.
- `student/`: Contains the pages available to students.
- `teacher/`: Contains the pages used by teachers to manage their Halaqah.

## Getting Started

Follow these steps to run Al-Mizan locally.

### Requirements

Make sure you have the following installed:

- PHP 8.0 or later
- MySQL or MariaDB
- Apache server (XAMPP is recommended)
- A web browser

### 1. Clone the Repository

```bash
git clone <repository-url>
```

Move the project folder into your local server directory.

For XAMPP, this is usually:

```text
C:\xampp\htdocs\
```

### 2. Create the Database

1. Start Apache and MySQL from the XAMPP Control Panel.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create a database for the project.
4. Import the `database/schema.sql` file.

The SQL file contains the database structure, the 114 Surahs, and sample Halaqah data.

### 3. Configure the Database Connection

Open `config/database.php` and update the connection settings according to your local MySQL configuration.

```php
$host = 'localhost';
$dbname = 'your_database_name';
$username = 'root';
$password = '';
```

Make sure the database name matches the one you created.

### 4. Run the Application

Open your browser and navigate to:

```text
http://localhost/masjidi/
```

You should now be able to access the application.

## User Roles

Al-Mizan provides two main types of accounts:

| Role | Access |
|---|---|
| Student | Personal dashboard, memorization progress, revision tasks, and learning history. |
| Teacher | Halaqah management, student profiles, portion assignments, and session evaluations. |

Each role has access to its own pages and features through role-based authentication.

## Project Goal

The main goal of Al-Mizan is to make Quran memorization easier to organize and follow, both for students and teachers.

Instead of relying on scattered notes and manually tracking every lesson, the application provides a clear record of each student's journey, helping teachers spend less time managing records and more time focusing on teaching.

---

