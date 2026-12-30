<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Edit Course';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'Invalid course ID.');
    redirect('courses/index.php');
}

$stmt = $pdo->prepare(
    "SELECT id, course_code, course_name, credit_hour,
            department_id, teacher_id
     FROM courses
     WHERE id = :id
     LIMIT 1"
);

$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    set_flash('error', 'Course not found.');
    redirect('courses/index.php');
}

$departments = $pdo->query(
    "SELECT id, department_name
     FROM departments
     WHERE archived_at IS NULL
     ORDER BY department_name"
)->fetchAll();

$teachers = $pdo->query(
    "SELECT id, first_name, last_name
     FROM teachers
     WHERE archived_at IS NULL
     ORDER BY first_name, last_name"
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<main class="main-content">

    <div class="page-header">
        <h1>Edit Course</h1>
        <p>Update course information.</p>
    </div>

    <?php if ($error = get_flash('error')): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="card">

        <div class="card-header">
            <h2>Course Information</h2>
        </div>

        <div class="card-body">

            <form action="<?= e(url('courses/update.php')) ?>" method="POST">

                <?= csrf_field() ?>

                <input type="hidden" name="id" value="<?= (int) $course['id'] ?>">

                <div class="form-group">
                    <label for="course_code">Course Code</label>
                    <input type="text" id="course_code" name="course_code" class="form-control" maxlength="30"
                        value="<?= e($course['course_code']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="course_name">Course Name</label>
                    <input type="text" id="course_name" name="course_name" class="form-control" maxlength="150"
                        value="<?= e($course['course_name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="credit_hour">Credit Hour</label>
                    <input type="number" id="credit_hour" name="credit_hour" class="form-control" min="1" max="255"
                        value="<?= (int) $course['credit_hour'] ?>" required>
                </div>

                <div class="form-group">
                    <label for="department_id">Department</label>
                    <select id="department_id" name="department_id" class="form-control" required>
                        <option value="">Select Department</option>

                        <?php foreach ($departments as $department): ?>
                            <option value="<?= (int) $department['id'] ?>" <?= (int) $course['department_id'] ===
                                   (int) $department['id']
                                   ? 'selected' : '' ?>>
                                <?= e($department['department_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label for="teacher_id">Teacher (Optional)</label>
                    <select id="teacher_id" name="teacher_id" class="form-control">
                        <option value="">No Teacher Assigned</option>

                        <?php foreach ($teachers as $teacher): ?>
                            <option value="<?= (int) $teacher['id'] ?>" <?= (int) ($course['teacher_id'] ?? 0) ===
                                   (int) $teacher['id']
                                   ? 'selected' : '' ?>>
                                <?= e(
                                    $teacher['first_name'] . ' ' .
                                    $teacher['last_name']
                                ) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Course
                </button>

                <a href="<?= e(url('courses/index.php')) ?>" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>