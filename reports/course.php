<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Course Report';

$sql = "
    SELECT
        c.course_code,
        c.course_name,
        c.credit_hour,
        d.department_name,
        CONCAT(t.first_name, ' ', t.last_name) AS teacher_name
    FROM courses c
    LEFT JOIN departments d ON d.id = c.department_id
    LEFT JOIN teachers t ON t.id = c.teacher_id
    WHERE c.archived_at IS NULL
    ORDER BY c.course_code
";

$stmt = $pdo->query($sql);
$courses = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1>Course Report</h1>
        <p>List of all active courses.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Courses (<?= count($courses) ?>)</h2>
            <button onclick="window.print()" class="btn btn-primary">
                Print Report
            </button>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Credit Hour</th>
                        <th>Department</th>
                        <th>Teacher</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($courses)): ?>
                        <tr>
                            <td colspan="6">No courses found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($courses as $index => $course): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= e($course['course_code']) ?></td>
                                <td><?= e($course['course_name']) ?></td>
                                <td><?= (int) $course['credit_hour'] ?></td>
                                <td><?= e($course['department_name'] ?? 'N/A') ?></td>
                                <td><?= e($course['teacher_name'] ?? 'Not Assigned') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>