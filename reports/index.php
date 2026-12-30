<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Reports Dashboard';

// Main Statistics
$totalStudents = (int) $pdo->query(
    "SELECT COUNT(*) FROM students WHERE archived_at IS NULL"
)->fetchColumn();

$totalDepartments = (int) $pdo->query(
    "SELECT COUNT(*) FROM departments WHERE archived_at IS NULL"
)->fetchColumn();

$totalTeachers = (int) $pdo->query(
    "SELECT COUNT(*) FROM teachers WHERE archived_at IS NULL"
)->fetchColumn();

$totalCourses = (int) $pdo->query(
    "SELECT COUNT(*) FROM courses WHERE archived_at IS NULL"
)->fetchColumn();

$totalEnrollments = (int) $pdo->query(
    "SELECT COUNT(*) FROM enrollments"
)->fetchColumn();

// Attendance Summary
$attendanceSummary = $pdo->query(
    "SELECT status, COUNT(*) AS total
     FROM attendance
     GROUP BY status"
)->fetchAll();

$attendanceCounts = [
    'present' => 0,
    'absent' => 0,
    'late' => 0,
    'excused' => 0,
];

foreach ($attendanceSummary as $item) {
    if (array_key_exists($item['status'], $attendanceCounts)) {
        $attendanceCounts[$item['status']] = (int) $item['total'];
    }
}

$totalAttendance = array_sum($attendanceCounts);

$attendancePercentages = [];

foreach ($attendanceCounts as $status => $count) {
    $attendancePercentages[$status] = $totalAttendance > 0
        ? ($count / $totalAttendance) * 100
        : 0;
}

$reports = [
    [
        'number' => '01',
        'title' => 'Student Report',
        'description' => 'View registered students and their academic information.',
        'icon' => 'fa-user-graduate',
        'color' => 'report-blue',
        'url' => 'reports/students.php',
    ],
    [
        'number' => '02',
        'title' => 'Department Report',
        'description' => 'Review departments and their student statistics.',
        'icon' => 'fa-building',
        'color' => 'report-purple',
        'url' => 'reports/departments.php',
    ],
    [
        'number' => '03',
        'title' => 'Course Report',
        'description' => 'Explore available courses and course information.',
        'icon' => 'fa-book-open',
        'color' => 'report-green',
        'url' => 'reports/courses.php',
    ],
    [
        'number' => '04',
        'title' => 'Teacher Report',
        'description' => 'View registered teachers and department assignments.',
        'icon' => 'fa-chalkboard-teacher',
        'color' => 'report-orange',
        'url' => 'reports/teachers.php',
    ],
    [
        'number' => '05',
        'title' => 'Enrollment Report',
        'description' => 'Review student course registration records.',
        'icon' => 'fa-clipboard-list',
        'color' => 'report-cyan',
        'url' => 'reports/enrollments.php',
    ],
    [
        'number' => '06',
        'title' => 'Attendance Report',
        'description' => 'Monitor student attendance and attendance status.',
        'icon' => 'fa-calendar-check',
        'color' => 'report-red',
        'url' => 'reports/attendance.php',
    ],
];

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<main class="main-content">

    <div class="reports-page">

        <!-- Hero -->
        <section class="reports-hero">

            <div class="reports-hero-content">

                <span class="reports-eyebrow">
                    <i class="fas fa-chart-line"></i>
                    SYSTEM ANALYTICS
                </span>

                <h1>Reports Dashboard</h1>

                <p>
                    Monitor academic activities, explore system statistics
                    and access detailed institutional reports.
                </p>

            </div>

            <div class="reports-hero-icon">
                <i class="fas fa-chart-pie"></i>
            </div>

        </section>

        <!-- Flash Message -->
        <?php if ($message = get_flash('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <section class="reports-stats">

            <div class="report-stat-card">
                <div class="report-stat-top">
                    <div class="report-stat-icon stat-students">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <span class="report-stat-label">STUDENTS</span>
                </div>

                <h2>
                    <?= number_format($totalStudents) ?>
                </h2>
                <p>Total registered students</p>
            </div>

            <div class="report-stat-card">
                <div class="report-stat-top">
                    <div class="report-stat-icon stat-departments">
                        <i class="fas fa-building"></i>
                    </div>
                    <span class="report-stat-label">DEPARTMENTS</span>
                </div>

                <h2>
                    <?= number_format($totalDepartments) ?>
                </h2>
                <p>Active departments</p>
            </div>

            <div class="report-stat-card">
                <div class="report-stat-top">
                    <div class="report-stat-icon stat-teachers">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <span class="report-stat-label">TEACHERS</span>
                </div>

                <h2>
                    <?= number_format($totalTeachers) ?>
                </h2>
                <p>Registered teachers</p>
            </div>

            <div class="report-stat-card">
                <div class="report-stat-top">
                    <div class="report-stat-icon stat-courses">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <span class="report-stat-label">COURSES</span>
                </div>

                <h2>
                    <?= number_format($totalCourses) ?>
                </h2>
                <p>Available courses</p>
            </div>

            <div class="report-stat-card">
                <div class="report-stat-top">
                    <div class="report-stat-icon stat-enrollments">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <span class="report-stat-label">ENROLLMENTS</span>
                </div>

                <h2>
                    <?= number_format($totalEnrollments) ?>
                </h2>
                <p>Total course registrations</p>
            </div>

        </section>

        <!-- Attendance Summary -->
        <section class="reports-attendance-card">

            <div class="reports-section-heading">

                <div>
                    <span class="reports-section-label">
                        ATTENDANCE ANALYTICS
                    </span>

                    <h2>Attendance Summary</h2>

                    <p>Overview of recorded student attendance.</p>
                </div>

                <div class="attendance-total">
                    <span>Total Records</span>
                    <strong>
                        <?= number_format($totalAttendance) ?>
                    </strong>
                </div>

            </div>

            <div class="attendance-summary-grid">

                <div class="attendance-summary-item">
                    <div class="attendance-summary-heading">
                        <div class="attendance-summary-icon present-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>

                        <span>Present</span>
                    </div>

                    <h3>
                        <?= number_format($attendanceCounts['present']) ?>
                    </h3>

                    <div class="attendance-progress">
                        <div class="attendance-progress-fill present-fill"
                            style="width: <?= number_format($attendancePercentages['present'], 2, '.', '') ?>%;"></div>
                    </div>

                    <small>
                        <?= number_format($attendancePercentages['present'], 1) ?>%
                        of records
                    </small>
                </div>

                <div class="attendance-summary-item">
                    <div class="attendance-summary-heading">
                        <div class="attendance-summary-icon absent-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>

                        <span>Absent</span>
                    </div>

                    <h3>
                        <?= number_format($attendanceCounts['absent']) ?>
                    </h3>

                    <div class="attendance-progress">
                        <div class="attendance-progress-fill absent-fill"
                            style="width: <?= number_format($attendancePercentages['absent'], 2, '.', '') ?>%;"></div>
                    </div>

                    <small>
                        <?= number_format($attendancePercentages['absent'], 1) ?>%
                        of records
                    </small>
                </div>

                <div class="attendance-summary-item">
                    <div class="attendance-summary-heading">
                        <div class="attendance-summary-icon late-icon">
                            <i class="fas fa-clock"></i>
                        </div>

                        <span>Late</span>
                    </div>

                    <h3>
                        <?= number_format($attendanceCounts['late']) ?>
                    </h3>

                    <div class="attendance-progress">
                        <div class="attendance-progress-fill late-fill"
                            style="width: <?= number_format($attendancePercentages['late'], 2, '.', '') ?>%;"></div>
                    </div>

                    <small>
                        <?= number_format($attendancePercentages['late'], 1) ?>%
                        of records
                    </small>
                </div>

                <div class="attendance-summary-item">
                    <div class="attendance-summary-heading">
                        <div class="attendance-summary-icon excused-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>

                        <span>Excused</span>
                    </div>

                    <h3>
                        <?= number_format($attendanceCounts['excused']) ?>
                    </h3>

                    <div class="attendance-progress">
                        <div class="attendance-progress-fill excused-fill"
                            style="width: <?= number_format($attendancePercentages['excused'], 2, '.', '') ?>%;"></div>
                    </div>

                    <small>
                        <?= number_format($attendancePercentages['excused'], 1) ?>%
                        of records
                    </small>
                </div>

            </div>

        </section>

        <!-- Available Reports -->
        <section class="reports-list-section">

            <div class="reports-list-heading">
                <div>
                    <span class="reports-section-label">
                        REPORT CENTER
                    </span>

                    <h2>Available Reports</h2>

                    <p>Select a report to view detailed information.</p>
                </div>

                <span class="reports-available-count">
                    <i class="fas fa-folder-open"></i>
                    <?= count($reports) ?> Reports Available
                </span>
            </div>

            <div class="reports-grid">

                <?php foreach ($reports as $report): ?>

                    <article class="report-item-card">

                        <div class="report-item-top">

                            <div class="report-item-icon <?= e($report['color']) ?>">
                                <i class="fas <?= e($report['icon']) ?>"></i>
                            </div>

                            <span class="report-item-number">
                                <?= e($report['number']) ?>
                            </span>

                        </div>

                        <h3>
                            <?= e($report['title']) ?>
                        </h3>

                        <p>
                            <?= e($report['description']) ?>
                        </p>

                        <a href="<?= e(url($report['url'])) ?>" class="report-view-link">
                            View Report
                            <i class="fas fa-arrow-right"></i>
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- Footer Information -->
        <div class="reports-footer-note">
            <i class="fas fa-shield-alt"></i>

            <span>
                Reports are generated using the current records in your
                Student Management System database.
            </span>
        </div>

    </div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>