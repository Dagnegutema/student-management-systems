<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Attendance Report';

$sql = "
    SELECT
        a.attendance_date,
        a.status,
        a.remarks,
        s.student_code,
        s.first_name,
        s.last_name,
        c.course_code,
        c.course_name
    FROM attendance a
    INNER JOIN students s ON s.id = a.student_id
    INNER JOIN courses c ON c.id = a.course_id
    ORDER BY a.attendance_date DESC, s.first_name
";

$stmt = $pdo->query($sql);
$records = $stmt->fetchAll();

$summary = [
    'present' => 0,
    'absent' => 0,
    'late' => 0,
    'excused' => 0
];

foreach ($records as $record) {
    if (isset($summary[$record['status']])) {
        $summary[$record['status']]++;
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1>Attendance Report</h1>
        <p>Student attendance records and summary.</p>
    </div>

    <div class="stats-grid">
        <div class="card">
            <h3>Total Records</h3>
            <h2><?= count($records) ?></h2>
        </div>

        <div class="card">
            <h3>Present</h3>
            <h2><?= $summary['present'] ?></h2>
        </div>

        <div class="card">
            <h3>Absent</h3>
            <h2><?= $summary['absent'] ?></h2>
        </div>

        <div class="card">
            <h3>Late</h3>
            <h2><?= $summary['late'] ?></h2>
        </div>

        <div class="card">
            <h3>Excused</h3>
            <h2><?= $summary['excused'] ?></h2>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Attendance Records</h2>
            <button onclick="window.print()" class="btn btn-primary">
                Print Report
            </button>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Student Code</th>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="7">No attendance records found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $index => $record): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= e($record['attendance_date']) ?></td>
                                <td><?= e($record['student_code']) ?></td>
                                <td>
                                    <?= e($record['first_name'] . ' ' . $record['last_name']) ?>
                                </td>
                                <td>
                                    <?= e($record['course_code'] . ' - ' . $record['course_name']) ?>
                                </td>
                                <td><?= e(ucfirst($record['status'])) ?></td>
                                <td><?= e($record['remarks'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>