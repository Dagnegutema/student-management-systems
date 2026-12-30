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
$token = $_POST['csrf_token'] ?? '';

if (!is_string($token) || !verify_csrf_token($token)) {
    set_flash('error', 'Invalid security token. Please try again.');
    redirect('enrollments/create.php');
}

$studentId = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
$courseId = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);

if (!$studentId || !$courseId) {
    set_flash('error', 'Please select a valid student and course.');
    redirect('enrollments/create.php');
}

try {
    // Check student
    $studentStmt = $pdo->prepare("
        SELECT id
        FROM students
        WHERE id = ?
          AND archived_at IS NULL
          AND status = 'active'
        LIMIT 1
    ");
    $studentStmt->execute([$studentId]);

    if (!$studentStmt->fetch()) {
        set_flash('error', 'Selected student is not active.');
        redirect('enrollments/create.php');
    }

    // Check course
    $courseStmt = $pdo->prepare("
        SELECT id
        FROM courses
        WHERE id = ?
          AND archived_at IS NULL
        LIMIT 1
    ");
    $courseStmt->execute([$courseId]);

    if (!$courseStmt->fetch()) {
        set_flash('error', 'Selected course is not available.');
        redirect('enrollments/create.php');
    }

    // Prevent duplicate enrollment
    $checkStmt = $pdo->prepare("
        SELECT id
        FROM enrollments
        WHERE student_id = ?
          AND course_id = ?
        LIMIT 1
    ");
    $checkStmt->execute([$studentId, $courseId]);

    if ($checkStmt->fetch()) {
        set_flash('error', 'Student is already enrolled in this course.');
        redirect('enrollments/create.php');
    }

    // Insert enrollment
    $stmt = $pdo->prepare("
        INSERT INTO enrollments (
            student_id,
            course_id,
            enrollment_date,
            status
        )
        VALUES (?, ?, CURDATE(), 'enrolled')
    ");

    $stmt->execute([$studentId, $courseId]);

    set_flash('success', 'Student enrolled successfully.');
    redirect('enrollments/index.php');

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash('error', 'Enrollment failed. Please try again.');
    redirect('enrollments/create.php');
}
