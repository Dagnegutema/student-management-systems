<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Enroll Student';

$students = $pdo->query("
    SELECT id, student_id, first_name, last_name
    FROM students
    WHERE archived_at IS NULL
      AND status = 'active'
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
            <h1>Enroll Student</h1>
            <p>Register a student for a course.</p>
        </div>

        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="store.php" method="POST">

                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="student_id">Select Student</label>

                    <select name="student_id" id="student_id" required>
                        <option value="">Choose Student</option>

                        <?php foreach ($students as $student): ?>
                            <option value="<?= (int) $student['id'] ?>">
                                <?= e($student['student_id']) ?> -
                                <?= e($student['first_name'] . ' ' . $student['last_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label for="course_id">Select Course</label>

                    <select name="course_id" id="course_id" required>
                        <option value="">Choose Course</option>

                        <?php foreach ($courses as $course): ?>
                            <option value="<?= (int) $course['id'] ?>">
                                <?= e($course['course_code']) ?> -
                                <?= e($course['course_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Enrollment
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>