```php
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('attendance/index.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid security token. Please try again.');
    redirect('attendance/index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$studentId = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
$courseId = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);

$date = trim($_POST['attendance_date'] ?? '');
$status = trim($_POST['status'] ?? '');
$remarks = trim($_POST['remarks'] ?? '');

$allowedStatuses = ['present', 'absent', 'late', 'excused'];

if (!$id || !$studentId || !$courseId) {
    set_flash('error', 'Please select a valid attendance record, student and course.');
    redirect('attendance/index.php');
}

if (
    !DateTime::createFromFormat('Y-m-d', $date) ||
    !in_array($status, $allowedStatuses, true) ||
    strlen($remarks) > 255
) {
    set_flash('error', 'Please enter valid attendance information.');
    redirect('attendance/edit.php?id=' . $id);
}

try {
    $check = $pdo->prepare("
        SELECT id
        FROM attendance
        WHERE id = :id
    ");
    $check->execute(['id' => $id]);

    if (!$check->fetch()) {
        set_flash('error', 'Attendance record not found.');
        redirect('attendance/index.php');
    }

    $studentCheck = $pdo->prepare("
        SELECT id
        FROM students
        WHERE id = :id
          AND archived_at IS NULL
    ");
    $studentCheck->execute(['id' => $studentId]);

    if (!$studentCheck->fetch()) {
        set_flash('error', 'Selected student is unavailable.');
        redirect('attendance/edit.php?id=' . $id);
    }

    $courseCheck = $pdo->prepare("
        SELECT id
        FROM courses
        WHERE id = :id
          AND archived_at IS NULL
    ");
    $courseCheck->execute(['id' => $courseId]);

    if (!$courseCheck->fetch()) {
        set_flash('error', 'Selected course is unavailable.');
        redirect('attendance/edit.php?id=' . $id);
    }

    $stmt = $pdo->prepare("
        UPDATE attendance
        SET
            student_id = :student_id,
            course_id = :course_id,
            attendance_date = :attendance_date,
            status = :status,
            remarks = :remarks
        WHERE id = :id
    ");

    $stmt->execute([
        'student_id' => $studentId,
        'course_id' => $courseId,
        'attendance_date' => $date,
        'status' => $status,
        'remarks' => $remarks !== '' ? $remarks : null,
        'id' => $id
    ]);

    set_flash('success', 'Attendance updated successfully.');

} catch (PDOException $e) {
    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        set_flash(
            'error',
            'An attendance record already exists for this student, course and date.'
        );
    } else {
        set_flash('error', 'Unable to update attendance. Please try again.');
    }
}

redirect('attendance/index.php');

