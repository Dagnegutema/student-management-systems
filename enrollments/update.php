<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('enrollments/index.php');
}

// Verify CSRF token
$token = $_POST['csrf_token'] ?? null;

if (!is_string($token) || !verify_csrf_token($token)) {
    http_response_code(403);
    exit('Invalid CSRF token. Please go back and try again.');
}

// Get enrollment ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'Invalid enrollment ID.');
    redirect('enrollments/index.php');
}

// Get form data
$student_id = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
$course_id = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
$status = trim($_POST['status'] ?? '');

$allowed_statuses = ['enrolled', 'completed', 'dropped'];

if (
    !$student_id ||
    !$course_id ||
    !in_array($status, $allowed_statuses, true)
) {
    set_flash('error', 'Please provide valid enrollment information.');
    redirect('enrollments/edit.php?id=' . $id);
}

try {
    // Check whether enrollment exists
    $check = $pdo->prepare(
        "SELECT id FROM enrollments WHERE id = :id"
    );
    $check->execute(['id' => $id]);

    if (!$check->fetch()) {
        set_flash('error', 'Enrollment not found.');
        redirect('enrollments/index.php');
    }

    // Check student
    $student = $pdo->prepare(
        "SELECT id FROM students
         WHERE id = :id AND archived_at IS NULL"
    );
    $student->execute(['id' => $student_id]);

    if (!$student->fetch()) {
        set_flash('error', 'Selected student was not found or is archived.');
        redirect('enrollments/edit.php?id=' . $id);
    }

    // Check course
    $course = $pdo->prepare(
        "SELECT id FROM courses
         WHERE id = :id AND archived_at IS NULL"
    );
    $course->execute(['id' => $course_id]);

    if (!$course->fetch()) {
        set_flash('error', 'Selected course was not found or is archived.');
        redirect('enrollments/edit.php?id=' . $id);
    }

    // Prevent duplicate enrollment
    $duplicate = $pdo->prepare(
        "SELECT id FROM enrollments
         WHERE student_id = :student_id
         AND course_id = :course_id
         AND id != :id"
    );

    $duplicate->execute([
        'student_id' => $student_id,
        'course_id' => $course_id,
        'id' => $id
    ]);

    if ($duplicate->fetch()) {
        set_flash('error', 'This student is already enrolled in this course.');
        redirect('enrollments/edit.php?id=' . $id);
    }

    // Update enrollment
    $update = $pdo->prepare(
        "UPDATE enrollments
         SET student_id = :student_id,
             course_id = :course_id,
             status = :status
         WHERE id = :id"
    );

    $update->execute([
        'student_id' => $student_id,
        'course_id' => $course_id,
        'status' => $status,
        'id' => $id
    ]);

    set_flash('success', 'Enrollment updated successfully.');
    redirect('enrollments/index.php');

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash('error', 'Unable to update enrollment. Please try again.');
    redirect('enrollments/edit.php?id=' . $id);
}
