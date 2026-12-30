<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Grade Report';

$sql = "
    SELECT
        s.student_code,
        s.first_name,
        s.last_name,
        c.course_code,
        c.course_name,
        g.*
    FROM grades g
    INNER JOIN students s ON s.id = g.student_id
    INNER JOIN courses c ON c.id = g.course_id
    ORDER BY s.first_name, c.course_code
";

$stmt = $pdo->query($sql);
$grades = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1>Grade Report</h1>
        <p>Student academic performance report.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Grade Records (<?= count($grades) ?>)</h2>

            <button onclick="window.print()" class="btn btn-primary">
                Print Report
            </button>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student Code</th>
                        <th>Student Name</th>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Grade</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($grades)): ?>
                        <tr>
                            <td colspan="6">No grade records found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($grades as $index => $grade): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= e($grade['student_code']) ?></td>
                                <td>
                                    <?= e($grade['first_name'] . ' ' . $grade['last_name']) ?>
                                </td>
                                <td><?= e($grade['course_code']) ?></td>
                                <td><?= e($grade['course_name']) ?></td>
                                <td><?= e((string) ($grade['grade'] ?? 'N/A')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>