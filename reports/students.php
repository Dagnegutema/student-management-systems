<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Students Report';

/*
|--------------------------------------------------------------------------
| Fetch Student Report
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        s.id,
        s.student_id,
        s.first_name,
        s.last_name,
        s.email,
        s.phone,
        s.gender,
        s.status,
        s.created_at,
        d.department_name
    FROM students s
    LEFT JOIN departments d
        ON d.id = s.department_id
    WHERE s.archived_at IS NULL
    ORDER BY s.first_name ASC, s.last_name ASC
";

$stmt = $pdo->query($sql);
$students = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Report Statistics
|--------------------------------------------------------------------------
*/

$totalStudents = count($students);
$activeStudents = 0;
$inactiveStudents = 0;
$graduatedStudents = 0;

foreach ($students as $student) {
    if ($student['status'] === 'active') {
        $activeStudents++;
    } elseif ($student['status'] === 'inactive') {
        $inactiveStudents++;
    } elseif ($student['status'] === 'graduated') {
        $graduatedStudents++;
    }
}

/*
|--------------------------------------------------------------------------
| CSV Export
|--------------------------------------------------------------------------
*/

if (isset($_GET['export']) && $_GET['export'] === 'csv') {

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=students_report.csv');

    $output = fopen('php://output', 'w');

    // UTF-8 BOM for Excel
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    fputcsv($output, [
        'Student ID',
        'First Name',
        'Last Name',
        'Email',
        'Phone',
        'Gender',
        'Department',
        'Status',
        'Registration Date'
    ]);

    foreach ($students as $student) {
        fputcsv($output, [
            $student['student_id'],
            $student['first_name'],
            $student['last_name'],
            $student['email'],
            $student['phone'],
            $student['gender'],
            $student['department_name'],
            $student['status'],
            $student['created_at']
        ]);
    }

    fclose($output);
    exit;
}

/*
|--------------------------------------------------------------------------
| Layout
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<main class="main-content">

    <div class="page-header">

        <div>
            <h1>Students Report</h1>
            <p>View and analyze student registration information.</p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">

            <a href="<?= e(url('reports/students.php?export=csv')) ?>" class="btn btn-primary">
                <i class="fas fa-file-csv"></i>
                Export CSV
            </a>

            <button type="button" onclick="window.print()" class="btn btn-secondary">
                <i class="fas fa-print"></i>
                Print Report
            </button>

        </div>

    </div>


    <!-- Statistics Cards -->

    <section class="stats-grid">

        <div class="stat-card">
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>

            <p>Total Students</p>
            <h2>
                <?= number_format($totalStudents) ?>
            </h2>
        </div>


        <div class="stat-card">
            <div class="icon">
                <i class="fas fa-user-check"></i>
            </div>

            <p>Active Students</p>
            <h2>
                <?= number_format($activeStudents) ?>
            </h2>
        </div>


        <div class="stat-card">
            <div class="icon">
                <i class="fas fa-user-clock"></i>
            </div>

            <p>Inactive Students</p>
            <h2>
                <?= number_format($inactiveStudents) ?>
            </h2>
        </div>


        <div class="stat-card">
            <div class="icon">
                <i class="fas fa-graduation-cap"></i>
            </div>

            <p>Graduated Students</p>
            <h2>
                <?= number_format($graduatedStudents) ?>
            </h2>
        </div>

    </section>


    <!-- Students Table -->

    <section class="content-section">

        <div class="section-header">

            <div>
                <h2>Student Registration Records</h2>

                <p>
                    <?= number_format($totalStudents) ?>
                    student record(s) found
                </p>
            </div>

        </div>


        <div class="table-responsive">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>


                <tbody>

                    <?php if (empty($students)): ?>

                        <tr>
                            <td colspan="9" class="text-center">
                                No student records found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($students as $index => $student): ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= e($student['student_id']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= e(
                                        $student['first_name'] . ' ' .
                                        $student['last_name']
                                    ) ?>
                                </td>

                                <td>
                                    <?= e($student['email']) ?>
                                </td>

                                <td>
                                    <?= e($student['phone']) ?>
                                </td>

                                <td>
                                    <?= e($student['gender']) ?>
                                </td>

                                <td>
                                    <?= e(
                                        $student['department_name'] ?? 'Not Assigned'
                                    ) ?>
                                </td>

                                <td>

                                    <?php
                                    $status = $student['status'];

                                    $statusClass = match ($status) {
                                        'active' => 'status-active',
                                        'inactive' => 'status-inactive',
                                        'graduated' => 'status-graduated',
                                        default => ''
                                    };
                                    ?>

                                    <span class="status-badge <?= e($statusClass) ?>">
                                        <?= e(ucfirst($status)) ?>
                                    </span>

                                </td>

                                <td>
                                    <?= e(
                                        $student['created_at']
                                        ? date(
                                            'M d, Y',
                                            strtotime($student['created_at'])
                                        )
                                        : '-'
                                    ) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>


<style>
    @media print {

        .main-navbar,
        .app-sidebar,
        .app-footer,
        .page-header button,
        .page-header a {
            display: none !important;
        }

        .main-content {
            margin: 0 !important;
            padding: 15px !important;
        }

        body {
            background: #fff !important;
        }

        .stat-card,
        .content-section {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
    }
</style>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>