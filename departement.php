<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Department Report';

$sql = "
    SELECT
        d.id,
        d.department_name,
        COUNT(s.id) AS total_students
    FROM departments d
    LEFT JOIN students s
        ON s.department_id = d.id
        AND s.archived_at IS NULL
    WHERE d.archived_at IS NULL
    GROUP BY d.id, d.department_name
    ORDER BY d.department_name
";

$stmt = $pdo->query($sql);
$departments = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1>Department Report</h1>
        <p>Department information and student totals.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Departments (
                <?= count($departments) ?>)
            </h2>
            <button onclick="window.print()" class="btn btn-primary">
                Print Report
            </button>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Department Name</th>
                        <th>Total Students</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($departments)): ?>
                        <tr>
                            <td colspan="3">No departments found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($departments as $index => $department): ?>
                            <tr>
                                <td>
                                    <?= $index + 1 ?>
                                </td>
                                <td>
                                    <?= e($department['department_name']) ?>
                                </td>
                                <td>
                                    <?= (int) $department['total_students'] ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>