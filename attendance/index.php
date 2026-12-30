<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Attendance Management';

$sql = "
    SELECT
        a.id,
        a.attendance_date,
        a.status,
        a.remarks,
        s.student_id,
        s.first_name,
        s.last_name,
        c.course_code,
        c.course_name
    FROM attendance a
    INNER JOIN students s ON a.student_id = s.id
    INNER JOIN courses c ON a.course_id = c.id
    ORDER BY a.attendance_date DESC, a.id DESC
";

$attendance = $pdo->query($sql)->fetchAll();

/* Attendance Statistics */

$stats = [
    'total' => count($attendance),
    'present' => 0,
    'absent' => 0,
    'late' => 0,
    'excused' => 0
];

foreach ($attendance as $record) {
    $status = strtolower($record['status']);

    if (isset($stats[$status])) {
        $stats[$status]++;
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<main class="main-content attendance-page">

    <!-- Page Header -->

    <section class="attendance-hero">

        <div class="attendance-hero-content">
            <span class="attendance-eyebrow">
                ACADEMIC MANAGEMENT / ATTENDANCE
            </span>

            <h1>Attendance Management</h1>

            <p>
                Monitor student attendance, manage daily records
                and keep your academic activities organized.
            </p>
        </div>

        <div class="attendance-hero-actions">

            <a href="<?= e(url('attendance/create.php')) ?>" class="attendance-primary-btn">
                <span>+</span>
                Take Attendance
            </a>

        </div>

        <div class="attendance-hero-decoration"></div>

    </section>

    <!-- Statistics -->

    <section class="attendance-stat-grid">

        <article class="attendance-stat-card attendance-stat-total">
            <div class="attendance-stat-icon">▦</div>
            <div>
                <span>Total Records</span>
                <h2>
                    <?= number_format($stats['total']) ?>
                </h2>
                <small>All attendance records</small>
            </div>
        </article>

        <article class="attendance-stat-card attendance-stat-present">
            <div class="attendance-stat-icon">✓</div>
            <div>
                <span>Present</span>
                <h2>
                    <?= number_format($stats['present']) ?>
                </h2>
                <small>Present records</small>
            </div>
        </article>

        <article class="attendance-stat-card attendance-stat-absent">
            <div class="attendance-stat-icon">×</div>
            <div>
                <span>Absent</span>
                <h2>
                    <?= number_format($stats['absent']) ?>
                </h2>
                <small>Absent records</small>
            </div>
        </article>

        <article class="attendance-stat-card attendance-stat-late">
            <div class="attendance-stat-icon">◷</div>
            <div>
                <span>Late</span>
                <h2>
                    <?= number_format($stats['late']) ?>
                </h2>
                <small>Late records</small>
            </div>
        </article>

        <article class="attendance-stat-card attendance-stat-excused">
            <div class="attendance-stat-icon">ⓘ</div>
            <div>
                <span>Excused</span>
                <h2>
                    <?= number_format($stats['excused']) ?>
                </h2>
                <small>Excused records</small>
            </div>
        </article>

    </section>

    <!-- Attendance Table -->

    <section class="attendance-content-card">

        <div class="attendance-table-header">

            <div>
                <span class="attendance-section-label">RECORD MANAGEMENT</span>
                <h2>Attendance Records</h2>
                <p>View and manage registered attendance information.</p>
            </div>

            <div class="attendance-record-count">
                <?= number_format($stats['total']) ?> Records
            </div>

        </div>

        <!-- Search -->

        <div class="attendance-toolbar">

            <div class="attendance-search-box">
                <span>⌕</span>
                <input type="search" id="attendanceSearch" placeholder="Search student, ID, course or status..."
                    aria-label="Search attendance records">
            </div>

            <button type="button" class="attendance-reset-btn" id="attendanceReset">
                Reset
            </button>

        </div>

        <!-- Table -->

        <div class="attendance-table-wrapper">

            <table class="attendance-modern-table" id="attendanceTable">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Student Information</th>
                        <th>Course Information</th>
                        <th>Attendance Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($attendance)): ?>

                        <tr>
                            <td colspan="7" class="attendance-empty">
                                <div class="attendance-empty-icon">▦</div>
                                <h3>No Attendance Records</h3>
                                <p>Start by creating your first attendance record.</p>

                                <a href="<?= e(url('attendance/create.php')) ?>" class="attendance-primary-btn">
                                    + Take Attendance
                                </a>
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($attendance as $index => $row): ?>

                            <tr class="attendance-data-row">

                                <td>
                                    <span class="attendance-row-number">
                                        <?= $index + 1 ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="attendance-student-info">

                                        <div class="attendance-avatar">
                                            <?= e(strtoupper(substr($row['first_name'], 0, 1))) ?>
                                        </div>

                                        <div>
                                            <strong>
                                                <?= e($row['first_name'] . ' ' . $row['last_name']) ?>
                                            </strong>

                                            <small>
                                                ID:
                                                <?= e($row['student_id']) ?>
                                            </small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <div class="attendance-course-info">
                                        <strong>
                                            <?= e($row['course_code']) ?>
                                        </strong>

                                        <small>
                                            <?= e($row['course_name']) ?>
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    <span class="attendance-date">
                                        <?= e(date('d M Y', strtotime($row['attendance_date']))) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="attendance-status status-<?= e($row['status']) ?>">
                                        <span class="attendance-status-dot"></span>
                                        <?= e(ucfirst($row['status'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="attendance-remarks">
                                        <?= e($row['remarks'] ?: 'No remarks') ?>
                                    </span>
                                </td>

                                <td>
                                    <a href="<?= e(url('attendance/edit.php?id=' . (int) $row['id'])) ?>"
                                        class="attendance-edit-btn">
                                        <span>✎</span>
                                        Edit
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    <tr id="attendanceNoResults" hidden>
                        <td colspan="7" class="attendance-no-results">
                            No matching attendance records found.
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="attendance-table-footer">
            <span>Student Management System</span>
            <span>Attendance Records</span>
        </div>

    </section>

</main>

<script src="<?= e(url('assets/js/attendance.js')) ?>"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>