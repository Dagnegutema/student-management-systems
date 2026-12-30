<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Edit Teacher';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid teacher ID.');
}

$stmt = $pdo->prepare(
    "SELECT *
     FROM teachers
     WHERE id = :id
     AND archived_at IS NULL
     LIMIT 1"
);

$stmt->execute(['id' => $id]);
$teacher = $stmt->fetch();

if (!$teacher) {
    http_response_code(404);
    exit('Teacher not found.');
}

$departments = $pdo->query(
    "SELECT id, department_name
     FROM departments
     WHERE status = 'active'
     AND archived_at IS NULL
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
            <h1>Edit Teacher</h1>
            <p>Update teacher information.</p>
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

        <form method="POST" action="<?= e(url('teachers/update.php')) ?>" data-validate>

            <?= csrf_field() ?>

            <input type="hidden" name="id" value="<?= (int) $teacher['id'] ?>">

            <div class="form-group">
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" name="first_name" class="form-control" maxlength="100" required
                    value="<?= e($teacher['first_name']) ?>">
            </div>

            <div class="form-group">
                <label for="last_name">Last Name *</label>
                <input type="text" id="last_name" name="last_name" class="form-control" maxlength="100" required
                    value="<?= e($teacher['last_name']) ?>">
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" maxlength="150" required
                    value="<?= e($teacher['email']) ?>">
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" class="form-control" maxlength="20"
                    value="<?= e($teacher['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="department_id">Department</label>

                <select id="department_id" name="department_id" class="form-control">
                    <option value="">Not assigned</option>

                    <?php foreach ($departments as $department): ?>
                        <option value="<?= (int) $department['id'] ?>" <?= (string) $teacher['department_id'] === (string) $department['id'] ? 'selected' : '' ?>
                            >
                            <?= e($department['department_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Teacher
            </button>

            <a href="<?= e(url('teachers/index.php')) ?>" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>