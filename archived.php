<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Archived Students';

$stmt = $pdo->query(
    "SELECT
        s.id,
        s.student_id,
        s.first_name,
        s.last_name,
        s.email,
        s.archived_at,
        d.department_name
     FROM students s
     LEFT JOIN departments d
        ON s.department_id = d.id
     WHERE s.archived_at IS NOT NULL
     ORDER BY s.archived_at DESC"
);

$students = $stmt->fetchAll();

$success = get_flash('success');
$error = get_flash('error');

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="page-content">

    <div class="page-header">
        <div>
            <h1>Archived Students</h1>
            <p>View students moved to archive.</p>
        </div>

        <a href="<?= e(url('students/index.php')) ?>" class="btn btn-secondary">
            Back to Students
        </a>
    </div>

    <section class="section">

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <p>
            Total Archived Students:
            <strong>
                <?= count($students) ?>
            </strong>
        </p>

        <div class="table-responsive">

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Archived Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($students)): ?>

                        <?php foreach ($students as $index => $student): ?>

                            <tr>
                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <?= e($student['student_id']) ?>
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
                                    <?= e(
                                        $student['department_name']
                                        ?? 'Not assigned'
                                    ) ?>
                                </td>

                                <td>
                                    <?= e($student['archived_at']) ?>
                                </td>

                                <td>
                                    <form method="POST" action="<?= e(url('students/restore.php')) ?>">

                                        <?= csrf_field() ?>

                                        <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">

                                        <button type="submit" class="btn btn-primary">
                                            Restore
                                        </button>

                                    </form>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">
                                No archived students found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>