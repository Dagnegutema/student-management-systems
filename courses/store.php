<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('courses/index.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request. Please try again.');
    redirect('courses/create.php');
}

$course_code = strtoupper(trim($_POST['course_code'] ?? ''));
$course_name = trim($_POST['course_name'] ?? '');
$credit_hour = $_POST['credit_hour'] ?? '';
$department_id = $_POST['department_id'] ?? '';
$teacher_id = $_POST['teacher_id'] ?? '';

if (
    $course_code === '' ||
    strlen($course_code) > 30 ||
    $course_name === '' ||
    strlen($course_name) > 150 ||
    !ctype_digit((string) $credit_hour) ||
    (int) $credit_hour < 1 ||
    (int) $credit_hour > 255 ||
    !ctype_digit((string) $department_id) ||
    (int) $department_id < 1 ||
    ($teacher_id !== '' &&
        (!ctype_digit((string) $teacher_id) ||
            (int) $teacher_id < 1))
) {
    set_flash('error', 'Please provide valid course information.');
    redirect('courses/create.php');
}

try {
    $checkDepartment = $pdo->prepare(
        "SELECT id
         FROM departments
         WHERE id = :id
         AND status = 'active'
         AND archived_at IS NULL"
    );

    $checkDepartment->execute([
        'id' => (int) $department_id
    ]);

    if (!$checkDepartment->fetch()) {
        set_flash('error', 'Please select a valid active department.');
        redirect('courses/create.php');
    }

    if ($teacher_id !== '') {
        $checkTeacher = $pdo->prepare(
            "SELECT id
             FROM teachers
             WHERE id = :id
             AND archived_at IS NULL"
        );

        $checkTeacher->execute([
            'id' => (int) $teacher_id
        ]);

        if (!$checkTeacher->fetch()) {
            set_flash('error', 'Please select a valid teacher.');
            redirect('courses/create.php');
        }
    }

    $stmt = $pdo->prepare(
        "INSERT INTO courses
            (
                course_code,
                course_name,
                credit_hour,
                department_id,
                teacher_id
            )
         VALUES
            (
                :course_code,
                :course_name,
                :credit_hour,
                :department_id,
                :teacher_id
            )"
    );

    $stmt->execute([
        'course_code' => $course_code,
        'course_name' => $course_name,
        'credit_hour' => (int) $credit_hour,
        'department_id' => (int) $department_id,
        'teacher_id' => $teacher_id !== ''
            ? (int) $teacher_id
            : null
    ]);

    set_flash('success', 'Course registered successfully.');
    redirect('courses/index.php');

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash(
        'error',
        'Course could not be saved. Course code may already exist.'
    );

    redirect('courses/create.php');
}
