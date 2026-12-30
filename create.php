<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Add Teacher';

$departments = $pdo->query(
    "SELECT id, department_name
     FROM departments
     WHERE archived_at IS NULL
     AND status = 'active'
     ORDER BY department_name"
)->fetchAll();

$success = get_flash('success');
$error = get_flash('error');

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="page-content">

    <div class="page-header">
        <div>
            <h1>Add Teacher</h1>
            <p>Register a new teacher.</p>
        </div>

        <a href="<?= e(url('teachers/index.php')) ?>" class="btn btn-secondary">
            Back to Teachers
        </a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <section class="section">

        <form method="POST" action="<?= e(url('teachers/store.php')) ?>" data-validate>

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" name="first_name" class="form-control" maxlength="100" required>
            </div>

            <div class="form-group">
                <label for="last_name">Last Name *</label>
                <input type="text" id="last_name" name="last_name" class="form-control" maxlength="100" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" maxlength="150" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" class="form-control" maxlength="20">
            </div>

            <div class="form-group">
                <label for="department_id">Department</label>

                <select id="department_id" name="department_id" class="form-control">
                    <option value="">Not assigned</option>

                    <?php foreach ($departments as $department): ?>
                        <option value="<?= (int) $department['id'] ?>">
                            <?= e($department['department_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Register Teacher
            </button>

            <a href="<?= e(url('teachers/index.php')) ?>" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>