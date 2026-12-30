<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Add Course';

$departments = $pdo->query(
    "SELECT id, department_name
     FROM departments
     WHERE status = 'active'
     AND archived_at IS NULL
     ORDER BY department_name"
)->fetchAll();

$teachers = $pdo->query(
    "SELECT id, first_name, last_name
     FROM teachers
     WHERE archived_at IS NULL
     ORDER BY first_name, last_name"
)->fetchAll();

$success = get_flash('success');
$error = get_flash('error');

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="page-content">

    <div class="page-header">
        <div>
            <h1>Add Course</h1>
            <p>Register a new course.</p>
        </div>

        <a href="<?= e(url('courses/index.php')) ?>" class="btn btn-secondary">
            Back to Courses
        </a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <section class="section">

        <form method="POST" action="<?= e(url('courses/store.php')) ?>" data-validate>

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="course_code">Course Code *</label>
                <input type="text" id="course_code" name="course_code" class="form-control" maxlength="30"
                    placeholder="Example: SE101" required>
            </div>

            <div class="form-group">
                <label for="course_name">Course Name *</label>
                <input type="text" id="course_name" name="course_name" class="form-control" maxlength="150"
                    placeholder="Enter course name" required>
            </div>

            <div class="form-group">
                <label for="credit_hour">Credit Hour *</label>
                <input type="number" id="credit_hour" name="credit_hour" class="form-control" min="1" max="255"
                    required>
            </div>

            <div class="form-group">
                <label for="department_id">Department *</label>

                <select id="department_id" name="department_id" class="form-control" required>
                    <option value="">Select Department</option>

                    <?php foreach ($departments as $department): ?>
                        <option value="<?= (int) $department['id'] ?>">
                            <?= e($department['department_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="teacher_id">Teacher</label>

                <select id="teacher_id" name="teacher_id" class="form-control">
                    <option value="">Select Teacher (Optional)</option>

                    <?php foreach ($teachers as $teacher): ?>
                        <option value="<?= (int) $teacher['id'] ?>">
                            <?= e(
                                $teacher['first_name'] . ' ' .
                                $teacher['last_name']
                            ) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Course
            </button>

            <a href="<?= e(url('courses/index.php')) ?>" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>