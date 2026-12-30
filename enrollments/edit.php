<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Edit Enrollment';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    set_flash('error', 'Invalid enrollment ID.');
    redirect('enrollments/index.php');
}

$stmt = $pdo->prepare("
    SELECT id, student_id, course_id, enrollment_date, status
    FROM enrollments
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);
$enrollment = $stmt->fetch();

if (!$enrollment) {
    set_flash('error', 'Enrollment not found.');
    redirect('enrollments/index.php');
}

$students = $pdo->query("
    SELECT id, student_id, first_name, last_name
    FROM students
    WHERE archived_at IS NULL
    ORDER BY first_name ASC
")->fetchAll();

$courses = $pdo->query("
    SELECT id, course_code, course_name
    FROM courses
    WHERE archived_at IS NULL
    ORDER BY course_code ASC
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Edit Enrollment</h1>
            <p>Update student course enrollment.</p>
        </div>

        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="update.php" method="POST">

                <?= csrf_field() ?>

                <input type="hidden" name="id" value="<?= (int) $enrollment['id'] ?>">

                <div class="form-group">
                    <label for="student_id">Student</label>

                    <select name="student_id" id="student_id" required>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= (int) $student['id'] ?>" <?= (int) $student['id'] === (int) $enrollment['student_id'] ? 'selected' : '' ?>>

                                <?= e($student['student_id']) ?> -
                                <?= e($student['first_name'] . ' ' . $student['last_name']) ?>

                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="course_id">Course</label>

                    <select name="course_id" id="course_id" required>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?= (int) $course['id'] ?>" <?= (int) $course['id'] === (int) $enrollment['course_id'] ? 'selected' : '' ?>>

                                <?= e($course['course_code']) ?> -
                                <?= e($course['course_name']) ?>

                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Enrollment Status</label>

                    <select name="status" id="status" required>
                        <?php
                        $statuses = ['enrolled', 'completed', 'dropped'];
                        foreach ($statuses as $status):
                            ?>
                            <option value="<?= e($status) ?>" <?= $enrollment['status'] === $status ? 'selected' : '' ?>>
                                <?= ucfirst($status) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Enrollment
                </button>

                <a href="index.php" class="btn btn-secondary">Cancel</a>

            </form>

        </div>
    </div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>