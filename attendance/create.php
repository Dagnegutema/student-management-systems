<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Take Attendance';

// Get active students
$students = $pdo->query("
    SELECT id, student_id, first_name, last_name
    FROM students
    WHERE archived_at IS NULL
      AND status = 'active'
    ORDER BY first_name, last_name
")->fetchAll();

// Get active courses
$courses = $pdo->query("
    SELECT id, course_code, course_name
    FROM courses
    WHERE archived_at IS NULL
    ORDER BY course_code
")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="page-content">

    <div class="page-header">
        <div>
            <h1>Take Attendance</h1>
            <p>Record student attendance.</p>
        </div>
    </div>

    <section class="section">

        <form action="<?= url('attendance/store.php') ?>" method="POST">

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="student_id">Student</label>

                <select name="student_id" id="student_id" required>
                    <option value="">Select Student</option>

                    <?php foreach ($students as $student): ?>
                        <option value="<?= (int) $student['id'] ?>">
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
                <label for="course_id">Course</label>

                <select name="course_id" id="course_id" required>
                    <option value="">Select Course</option>

                    <?php foreach ($courses as $course): ?>
                        <option value="<?= (int) $course['id'] ?>">
                            <?= e($course['course_code'] . ' - ' . $course['course_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="attendance_date">Attendance Date</label>
                <input type="date" name="attendance_date" id="attendance_date" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label for="status">Attendance Status</label>

                <select name="status" id="status" required>
                    <option value="present">Present</option>
                    <option value="absent">Absent</option>
                    <option value="late">Late</option>
                    <option value="excused">Excused</option>
                </select>
            </div>

            <div class="form-group">
                <label for="remarks">Remarks</label>

                <textarea name="remarks" id="remarks" rows="3" maxlength="255"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Attendance
            </button>

            <a href="<?= url('attendance/index.php') ?>" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>