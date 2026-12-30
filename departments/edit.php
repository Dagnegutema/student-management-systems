<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Edit Department';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid department ID.');
}

$stmt = $pdo->prepare(
    "SELECT *
     FROM departments
     WHERE id = :id
     LIMIT 1"
);

$stmt->execute(['id' => $id]);
$department = $stmt->fetch();

if (!$department) {
    http_response_code(404);
    exit('Department not found.');
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="page-content">

    <div class="page-header">
        <div>
            <h1>Edit Department</h1>
            <p>Update department information.</p>
        </div>

        <a href="<?= e(url('departments/index.php')) ?>" class="btn btn-secondary">
            Back to Departments
        </a>
    </div>

    <section class="section">

        <form method="POST" action="<?= e(url('departments/update.php')) ?>" data-validate>

            <?= csrf_field() ?>

            <input type="hidden" name="id" value="<?= (int) $department['id'] ?>">

            <div class="form-group">
                <label for="department_name">
                    Department Name *
                </label>

                <input type="text" id="department_name" name="department_name" class="form-control" maxlength="150"
                    required value="<?= e($department['department_name']) ?>">
            </div>

            <div class="form-group">
                <label for="description">
                    Description
                </label>

                <textarea id="description" name="description" class="form-control"
                    rows="5"><?= e($department['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="status">Status *</label>

                <select id="status" name="status" class="form-control" required>
                    <?php foreach (['active', 'inactive'] as $status): ?>
                        <option value="<?= e($status) ?>" <?= $department['status'] === $status ? 'selected' : '' ?>>
                            <?= e(ucfirst($status)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Department
            </button>

            <a href="<?= e(url('departments/index.php')) ?>" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>