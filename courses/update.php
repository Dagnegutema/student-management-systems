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
    redirect('courses/index.php');
}

$id = $_POST['id'] ?? '';
$course_code = strtoupper(trim($_POST['course_code'] ?? ''));
$course_name = trim($_POST['course_name'] ?? '');
$credit_hour = $_POST['credit_hour'] ?? '';
$department_id = $_POST['department_id'] ?? '';
$teacher_id = $_POST['teacher_id'] ?? '';

if (
    !ctype_digit((string) $id) ||
    (int) $id < 1 ||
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
    set_flash('error', 'Please enter valid course information.');
    redirect('courses/edit.php?id=' . (int) $id);
}

try {
    $checkCourse = $pdo->prepare(
        "SELECT id FROM courses WHERE id = :id"
    );
    $checkCourse->execute(['id' => (int) $id]);

    if (!$checkCourse->fetch()) {
        set_flash('error', 'Course not found.');
        redirect('courses/index.php');
    }

    $checkDepartment = $pdo->prepare(
        "SELECT id FROM departments
         WHERE id = :id AND archived_at IS NULL"
    );
    $checkDepartment->execute([
        'id' => (int) $department_id
    ]);

    if (!$checkDepartment->fetch()) {
        set_flash('error', 'Please select a valid department.');
        redirect('courses/edit.php?id=' . (int) $id);
    }

    if ($teacher_id !== '') {
        $checkTeacher = $pdo->prepare(
            "SELECT id FROM teachers
             WHERE id = :id AND archived_at IS NULL"
        );
        $checkTeacher->execute([
            'id' => (int) $teacher_id
        ]);

        if (!$checkTeacher->fetch()) {
            set_flash('error', 'Please select a valid teacher.');
            redirect('courses/edit.php?id=' . (int) $id);
        }
    }

    $stmt = $pdo->prepare(
        "UPDATE courses
         SET course_code = :course_code,
             course_name = :course_name,
             credit_hour = :credit_hour,
             department_id = :department_id,
             teacher_id = :teacher_id
         WHERE id = :id"
    );

    $stmt->execute([
        'course_code' => $course_code,
        'course_name' => $course_name,
        'credit_hour' => (int) $credit_hour,
        'department_id' => (int) $department_id,
        'teacher_id' => $teacher_id !== ''
            ? (int) $teacher_id
            : null,
        'id' => (int) $id
    ]);

    set_flash('success', 'Course updated successfully.');
    redirect('courses/index.php');

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash(
        'error',
        'Course update failed. The course code may already exist.'
    );

    redirect('courses/edit.php?id=' . (int) $id);
}
