<?php

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

$page_title = 'Dashboard';

$queries = [
    'students' => 'SELECT COUNT(*) FROM students WHERE archived_at IS NULL',
    'teachers' => 'SELECT COUNT(*) FROM teachers WHERE archived_at IS NULL',
    'departments' => 'SELECT COUNT(*) FROM departments WHERE archived_at IS NULL',
    'courses' => 'SELECT COUNT(*) FROM courses WHERE archived_at IS NULL',
    'enrollments' => 'SELECT COUNT(*) FROM enrollments',
    'attendance' => 'SELECT COUNT(*) FROM attendance'
];

$stats = [];

foreach ($queries as $key => $sql) {
    $stats[$key] = (int) $pdo->query($sql)->fetchColumn();
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
require_once __DIR__ . '/includes/sidebar.php';

?>

<main class="main-content dashboard-page">

    <!-- Welcome Section -->
    <section class="dashboard-welcome">
        <div class="welcome-content">
            <span class="welcome-label">STUDENT MANAGEMENT SYSTEM</span>

            <h1>Welcome to Dashboard</h1>

            <p>
                Manage your academic activities, monitor student records,
                and keep your institution organized in one place.
            </p>

            <div class="welcome-actions">
                <a href="<?= e(url('students/index.php')) ?>" class="dashboard-btn dashboard-btn-light">
                    View Students
                    <span>&rarr;</span>
                </a>

                <a href="<?= e(url('attendance/index.php')) ?>" class="dashboard-btn dashboard-btn-outline">
                    Attendance
                </a>
            </div>
        </div>

        <div class="welcome-decoration" aria-hidden="true">
            <div class="decoration-circle circle-one"></div>
            <div class="decoration-circle circle-two"></div>
            <div class="decoration-icon">✦</div>
        </div>
    </section>

    <!-- Page Heading -->
    <section class="dashboard-heading">
        <div>
            <span class="dashboard-eyebrow">OVERVIEW</span>
            <h2>System Statistics</h2>
            <p>Here is a summary of your institution's records.</p>
        </div>
    </section>

    <!-- Statistics Cards -->
    <section class="dashboard-stats-grid">

        <article class="dashboard-stat-card stat-students">
            <div class="stat-card-top">
                <div class="stat-icon">♙</div>
                <span class="stat-category">STUDENTS</span>
            </div>

            <h3>Total Students</h3>
            <p class="stat-number">
                <?= number_format($stats['students']) ?>
            </p>

            <div class="stat-card-footer">
                <span>Registered students</span>
                <span class="stat-arrow">&rarr;</span>
            </div>
        </article>

        <article class="dashboard-stat-card stat-teachers">
            <div class="stat-card-top">
                <div class="stat-icon">♧</div>
                <span class="stat-category">TEACHERS</span>
            </div>

            <h3>Total Teachers</h3>
            <p class="stat-number">
                <?= number_format($stats['teachers']) ?>
            </p>

            <div class="stat-card-footer">
                <span>Academic staff</span>
                <span class="stat-arrow">&rarr;</span>
            </div>
        </article>

        <article class="dashboard-stat-card stat-departments">
            <div class="stat-card-top">
                <div class="stat-icon">▦</div>
                <span class="stat-category">DEPARTMENTS</span>
            </div>

            <h3>Departments</h3>
            <p class="stat-number">
                <?= number_format($stats['departments']) ?>
            </p>

            <div class="stat-card-footer">
                <span>Academic departments</span>
                <span class="stat-arrow">&rarr;</span>
            </div>
        </article>

        <article class="dashboard-stat-card stat-courses">
            <div class="stat-card-top">
                <div class="stat-icon">▤</div>
                <span class="stat-category">COURSES</span>
            </div>

            <h3>Total Courses</h3>
            <p class="stat-number">
                <?= number_format($stats['courses']) ?>
            </p>

            <div class="stat-card-footer">
                <span>Available courses</span>
                <span class="stat-arrow">&rarr;</span>
            </div>
        </article>

        <article class="dashboard-stat-card stat-enrollments">
            <div class="stat-card-top">
                <div class="stat-icon">✓</div>
                <span class="stat-category">ENROLLMENTS</span>
            </div>

            <h3>Enrollments</h3>
            <p class="stat-number">
                <?= number_format($stats['enrollments']) ?>
            </p>

            <div class="stat-card-footer">
                <span>Course registrations</span>
                <span class="stat-arrow">&rarr;</span>
            </div>
        </article>

        <article class="dashboard-stat-card stat-attendance">
            <div class="stat-card-top">
                <div class="stat-icon">◷</div>
                <span class="stat-category">ATTENDANCE</span>
            </div>

            <h3>Attendance Records</h3>
            <p class="stat-number">
                <?= number_format($stats['attendance']) ?>
            </p>

            <div class="stat-card-footer">
                <span>Recorded attendance</span>
                <span class="stat-arrow">&rarr;</span>
            </div>
        </article>

    </section>

    <!-- Quick Actions -->
    <section class="dashboard-quick-section">

        <div class="dashboard-heading">
            <div>
                <span class="dashboard-eyebrow">QUICK ACCESS</span>
                <h2>Quick Actions</h2>
                <p>Access important management features quickly.</p>
            </div>
        </div>

        <div class="dashboard-actions-grid">

            <a href="<?= e(url('students/index.php')) ?>" class="dashboard-action-card">
                <span class="action-icon action-blue">♙</span>
                <span class="action-text">
                    <strong>Students</strong>
                    <small>Manage student records</small>
                </span>
                <span class="action-arrow">&rarr;</span>
            </a>

            <a href="<?= e(url('teachers/index.php')) ?>" class="dashboard-action-card">
                <span class="action-icon action-purple">♧</span>
                <span class="action-text">
                    <strong>Teachers</strong>
                    <small>Manage academic staff</small>
                </span>
                <span class="action-arrow">&rarr;</span>
            </a>

            <a href="<?= e(url('courses/index.php')) ?>" class="dashboard-action-card">
                <span class="action-icon action-orange">▤</span>
                <span class="action-text">
                    <strong>Courses</strong>
                    <small>Manage course information</small>
                </span>
                <span class="action-arrow">&rarr;</span>
            </a>

            <a href="<?= e(url('attendance/index.php')) ?>" class="dashboard-action-card">
                <span class="action-icon action-green">✓</span>
                <span class="action-text">
                    <strong>Attendance</strong>
                    <small>View attendance records</small>
                </span>
                <span class="action-arrow">&rarr;</span>
            </a>

            <a href="<?= e(url('grades/index.php')) ?>" class="dashboard-action-card">
                <span class="action-icon action-pink">★</span>
                <span class="action-text">
                    <strong>Grades</strong>
                    <small>Manage student grades</small>
                </span>
                <span class="action-arrow">&rarr;</span>
            </a>

            <a href="<?= e(url('reports/index.php')) ?>" class="dashboard-action-card">
                <span class="action-icon action-cyan">▥</span>
                <span class="action-text">
                    <strong>Reports</strong>
                    <small>View academic reports</small>
                </span>
                <span class="action-arrow">&rarr;</span>
            </a>

        </div>
    </section>

    <!-- System Information -->
    <section class="dashboard-info-card">
        <div class="info-icon">ⓘ</div>

        <div>
            <h3>System Overview</h3>
            <p>
                Use the navigation menu to manage students, teachers,
                departments, courses, enrollments, grades and attendance.
                Keep your academic records organized and up to date.
            </p>
        </div>
    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>