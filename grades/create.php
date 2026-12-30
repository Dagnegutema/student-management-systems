<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Add Grade';
$error = '';

$students = $pdo->query("
    SELECT id, student_id, first_name, last_name
    FROM students
    WHERE archived_at IS NULL
      AND status = 'active'
    ORDER BY first_name, last_name
")->fetchAll();

$courses = $pdo->query("
    SELECT id, course_code, course_name
    FROM courses
    WHERE archived_at IS NULL
    ORDER BY course_code
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Add New Grade</h1>
            <p>Enter student assessment and score information.</p>
        </div>

        <a href="<?= e(url('grades/index.php')) ?>" class="btn btn-secondary">
            Back to Grades
        </a>
    </div>

    <section class="content-section">

        <div class="section-header">
            <h2>Grade Information</h2>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form action="<?= e(url('grades/store.php')) ?>" method="POST">

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="student_id">Student *</label>

                <select name="student_id" id="student_id" required>
                    <option value="">Select Student</option>

                    <?php foreach ($students as $student): ?>
                        <option value="<?= (int) $student['id'] ?>">
                            <?= e($student['student_id'] . ' - ' .
                                $student['first_name'] . ' ' .
                                $student['last_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="course_id">Course *</label>

                <select name="course_id" id="course_id" required>
                    <option value="">Select Course</option>

                    <?php foreach ($courses as $course): ?>
                        <option value="<?= (int) $course['id'] ?>">
                            <?= e($course['course_code'] . ' - ' .
                                $course['course_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="assessment_name">Assessment Name *</label>

                <input type="text" id="assessment_name" name="assessment_name" maxlength="100"
                    placeholder="Example: Assignment 1, Mid Exam, Final Exam" required>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="score">Score *</label>

                    <input type="number" id="score" name="score" min="0" step="0.01" placeholder="Enter score" required>
                </div>

                <div class="form-group">
                    <label for="max_score">Maximum Score *</label>

                    <input type="number" id="max_score" name="max_score" min="0.01" step="0.01" value="100" required>
                </div>

            </div>

            <div class="form-group">
                <label for="remarks">Remarks</label>

                <textarea id="remarks" name="remarks" rows="4" maxlength="255"
                    placeholder="Optional remarks..."></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Save Grade
                </button>

                <a href="<?= e(url('grades/index.php')) ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>