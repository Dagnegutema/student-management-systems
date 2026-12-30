```php
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Edit Attendance';

/*
|--------------------------------------------------------------------------
| Get Attendance ID
|--------------------------------------------------------------------------
*/

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    set_flash('error', 'Invalid attendance ID.');
    redirect('attendance/index.php');
}

/*
|--------------------------------------------------------------------------
| Fetch Attendance Record
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        a.id,
        a.student_id,
        a.course_id,
        a.attendance_date,
        a.status,
        a.remarks
    FROM attendance a
    WHERE a.id = :id
");

$stmt->execute(['id' => $id]);
$attendance = $stmt->fetch();

if (!$attendance) {
    set_flash('error', 'Attendance record not found.');
    redirect('attendance/index.php');
}

/*
|--------------------------------------------------------------------------
| Fetch Students
|--------------------------------------------------------------------------
*/

$studentsStmt = $pdo->query("
    SELECT
        id,
        student_id,
        first_name,
        last_name
    FROM students
    WHERE archived_at IS NULL
    ORDER BY first_name, last_name
");

$students = $studentsStmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Fetch Courses
|--------------------------------------------------------------------------
*/

$coursesStmt = $pdo->query("
    SELECT
        id,
        course_code,
        course_name
    FROM courses
    WHERE archived_at IS NULL
    ORDER BY course_code
");

$courses = $coursesStmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Layout
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<main class="main-content">

    <div class="page-header">

        <div>
            <h1>Edit Attendance</h1>
            <p>Update student attendance information.</p>
        </div>

        <a href="<?= e(url('attendance/index.php')) ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Back to Attendance
        </a>

    </div>


    <section class="content-section">

        <div class="section-header">
            <div>
                <h2>Attendance Information</h2>
                <p>Modify the attendance record below.</p>
            </div>
        </div>


        <form action="<?= e(url('attendance/update.php')) ?>" method="POST">

            <?= csrf_field() ?>

            <input type="hidden" name="id" value="<?= (int) $attendance['id'] ?>">


            <div class="form-row">

                <div class="form-group">

                    <label for="student_id">Student</label>

                    <select name="student_id" id="student_id" required>

                        <option value="">Select Student</option>

                        <?php foreach ($students as $student): ?>

                            <option value="<?= (int) $student['id'] ?>" <?= (int) $attendance['student_id'] === (int) $student['id']
                                   ? 'selected'
                                   : '' ?>>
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

                            <option value="<?= (int) $course['id'] ?>" <?= (int) $attendance['course_id'] === (int) $course['id']
                                   ? 'selected'
                                   : '' ?>>
                                <?= e(
                                    $course['course_code'] . ' - ' .
                                    $course['course_name']
                                ) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>


            <div class="form-row">

                <div class="form-group">

                    <label for="attendance_date">
                        Attendance Date
                    </label>

                    <input type="date" name="attendance_date" id="attendance_date"
                        value="<?= e($attendance['attendance_date']) ?>" required>

                </div>


                <div class="form-group">

                    <label for="status">Attendance Status</label>

                    <select name="status" id="status" required>

                        <option value="present" <?= $attendance['status'] === 'present' ? 'selected' : '' ?>>
                            Present
                        </option>

                        <option value="absent" <?= $attendance['status'] === 'absent' ? 'selected' : '' ?>>
                            Absent
                        </option>

                        <option value="late" <?= $attendance['status'] === 'late' ? 'selected' : '' ?>>
                            Late
                        </option>

                        <option value="excused" <?= $attendance['status'] === 'excused' ? 'selected' : '' ?>>
                            Excused
                        </option>

                    </select>

                </div>

            </div>


            <div class="form-group">

                <label for="remarks">Remarks</label>

                <textarea name="remarks" id="remarks" rows="4" maxlength="255"
                    placeholder="Enter additional remarks..."><?= e($attendance['remarks']) ?></textarea>

            </div>


            <div class="form-actions">

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Attendance
                </button>

                <a href="<?= e(url('attendance/index.php')) ?>" class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>