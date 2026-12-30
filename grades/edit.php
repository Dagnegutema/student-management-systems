
```php
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Edit Grade';
$error = '';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    set_flash('error', 'Invalid grade ID.');
    redirect('grades/index.php');
}

// Get grade details.
$stmt = $pdo->prepare("
    SELECT *
    FROM grades
    WHERE id = :id
    LIMIT 1
");

$stmt->execute(['id' => $id]);
$grade = $stmt->fetch();

if (!$grade) {
    set_flash('error', 'Grade record not found.');
    redirect('grades/index.php');
}

// Get students.
$students = $pdo->query("
    SELECT id, student_id, first_name, last_name
    FROM students
    WHERE archived_at IS NULL
    ORDER BY first_name, last_name
")->fetchAll();

// Get courses.
$courses = $pdo->query("
    SELECT id, course_code, course_name
    FROM courses
    WHERE archived_at IS NULL
    ORDER BY course_code
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Edit Grade</h1>
            <p>Update student assessment and score information.</p>
        </div>

        <a href="<?= e(url('grades/index.php')) ?>"
           class="btn btn-secondary">
            Back to Grades
        </a>
    </div>

    <section class="content-section">

        <div class="section-header">
            <h2>Update Grade Information</h2>
        </div>

        <form action="<?= e(url('grades/update.php')) ?>" method="POST">

            <?= csrf_field() ?>

            <input type="hidden" name="id" value="<?= (int) $grade['id'] ?>">

            <div class="form-group">
                <label for="student_id">Student *</label>

                <select name="student_id" id="student_id" required>

                    <option value="">Select Student</option>

                    <?php foreach ($students as $student): ?>
                        <option
                            value="<?= (int) $student['id'] ?>"
                            <?= (int) $grade['student_id'] === (int) $student['id'] ? 'selected' : '' ?>
                        >
                            <?= e(
                                $student['student_id'] . ' - ' .
                                $student['first_name'] . ' ' .
                                $student['last_name']
                            ) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="course_id">Course *</label>

                <select name="course_id" id="course_id" required>

                    <option value="">Select Course</option>

                    <?php foreach ($courses as $course): ?>
                        <option
                            value="<?= (int) $course['id'] ?>"
                            <?= (int) $grade['course_id'] === (int) $course['id'] ? 'selected' : '' ?>
                        >
                            <?= e(
                                $course['course_code'] . ' - ' .
                                $course['course_name']
                            ) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="assessment_name">Assessment Name *</label>

                <input
                    type="text"
                    id="assessment_name"
                    name="assessment_name"
                    maxlength="100"
                    value="<?= e($grade['assessment_name']) ?>"
                    required
                >
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="score">Score *</label>

                    <input
                        type="number"
                        id="score"
                        name="score"
                        min="0"
                        step="0.01"
                        value="<?= e((string) $grade['score']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="max_score">Maximum Score *</label>

                    <input
                        type="number"
                        id="max_score"
                        name="max_score"
                        min="0.01"
                        step="0.01"
                        value="<?= e((string) $grade['max_score']) ?>"
                        required
                    >
                </div>

            </div>

            <div class="form-group">
                <label for="remarks">Remarks</label>

                <textarea
                    id="remarks"
                    name="remarks"
                    rows="4"
                    maxlength="255"
                ><?= e($grade['remarks']) ?></textarea>
            </div>

            <div class="form-actions">

                <button type="submit" class="btn btn-primary">
                    Update Grade
                </button>

                <a href="<?= e(url('grades/index.php')) ?>"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>