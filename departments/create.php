<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Add Department';

$success = get_flash('success');
$error = get_flash('error');

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="page-content">

    <div class="page-header">
        <div>
            <h1>Add Department</h1>
            <p>Create a new academic department.</p>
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

        <form method="POST" action="<?= e(url('departments/store.php')) ?>" data-validate>

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="department_name">
                    Department Name *
                </label>

                <input type="text" id="department_name" name="department_name" class="form-control"
                    placeholder="Enter department name" maxlength="150" required>
            </div>

            <div class="form-group">
                <label for="description">
                    Description
                </label>

                <textarea id="description" name="description" class="form-control" rows="5"
                    placeholder="Enter department description"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Department
            </button>

            <a href="<?= e(url('departments/index.php')) ?>" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>