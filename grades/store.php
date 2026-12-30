<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('grades/index.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid security token. Please try again.');
    redirect('grades/create.php');
}

$student_id = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
$course_id = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);

$assessment_name = trim($_POST['assessment_name'] ?? '');
$scoreInput = trim($_POST['score'] ?? '');
$maxScoreInput = trim($_POST['max_score'] ?? '');
$remarks = trim($_POST['remarks'] ?? '');

$score = filter_var($scoreInput, FILTER_VALIDATE_FLOAT);
$max_score = filter_var($maxScoreInput, FILTER_VALIDATE_FLOAT);

if (
    !$student_id ||
    !$course_id ||
    $assessment_name === '' ||
    $score === false ||
    $max_score === false ||
    $score < 0 ||
    $max_score <= 0 ||
    $score > $max_score
) {
    set_flash(
        'error',
        'Please enter valid grade information. Score must be between 0 and maximum score.'
    );
    redirect('grades/create.php');
}

if (strlen($assessment_name) > 100 || strlen($remarks) > 255) {
    set_flash('error', 'Assessment name or remarks are too long.');
    redirect('grades/create.php');
}

try {
    // Check that the student exists and is active.
    $studentStmt = $pdo->prepare("
        SELECT id
        FROM students
        WHERE id = :id
          AND archived_at IS NULL
          AND status = 'active'
        LIMIT 1
    ");

    $studentStmt->execute(['id' => $student_id]);

    if (!$studentStmt->fetch()) {
        set_flash('error', 'Selected student is not available.');
        redirect('grades/create.php');
    }

    // Check that the course exists and is not archived.
    $courseStmt = $pdo->prepare("
        SELECT id
        FROM courses
        WHERE id = :id
          AND archived_at IS NULL
        LIMIT 1
    ");

    $courseStmt->execute(['id' => $course_id]);

    if (!$courseStmt->fetch()) {
        set_flash('error', 'Selected course is not available.');
        redirect('grades/create.php');
    }

    // Insert the grade.
    $stmt = $pdo->prepare("
        INSERT INTO grades (
            student_id,
            course_id,
            assessment_name,
            score,
            max_score,
            remarks
        ) VALUES (
            :student_id,
            :course_id,
            :assessment_name,
            :score,
            :max_score,
            :remarks
        )
    ");

    $stmt->execute([
        'student_id' => $student_id,
        'course_id' => $course_id,
        'assessment_name' => $assessment_name,
        'score' => $score,
        'max_score' => $max_score,
        'remarks' => $remarks !== '' ? $remarks : null
    ]);

    set_flash('success', 'Grade added successfully.');
    redirect('grades/index.php');

} catch (PDOException $e) {
    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        set_flash(
            'error',
            'This assessment already exists for the selected student and course.'
        );
    } else {
        set_flash('error', 'Unable to save grade. Please try again.');
    }

    redirect('grades/create.php');
}