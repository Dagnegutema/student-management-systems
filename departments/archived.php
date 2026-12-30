<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Archived Departments';

$stmt = $pdo->query(
    "SELECT
        id,
        department_name,
        description,
        status,
        archived_at
     FROM departments
     WHERE archived_at IS NOT NULL
     ORDER BY archived_at DESC"
);

$departments = $stmt->fetchAll();

$success = get_flash('success');
$error = get_flash('error');

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="page-content">

    <div class="page-header">
        <div>
            <h1>Archived Departments</h1>
            <p>View and restore archived departments.</p>
        </div>

        <a href="<?= e(url('departments/index.php')) ?>" class="btn btn-secondary">
            Back to Departments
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
            Total Archived Departments:
            <strong><?= count($departments) ?></strong>
        </p>

        <div class="table-responsive">

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Department Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Archived Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($departments): ?>

                        <?php foreach ($departments as $index => $department): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= e($department['department_name']) ?>
                                </td>

                                <td>
                                    <?= e($department['description'] ?? '') ?>
                                </td>

                                <td>
                                    <?= e(ucfirst($department['status'])) ?>
                                </td>

                                <td>
                                    <?= e($department['archived_at']) ?>
                                </td>

                                <td>
                                    <form method="POST" action="<?= e(url('departments/restore.php')) ?>">

                                        <?= csrf_field() ?>

                                        <input type="hidden" name="id" value="<?= (int) $department['id'] ?>">

                                        <button type="submit" class="btn btn-primary">
                                            Restore
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">
                                No archived departments found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>