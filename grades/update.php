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
    redirect('grades/index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$student_id = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
$course_id = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);

$assessment_name = trim($_POST['assessment_name'] ?? '');
$scoreInput = trim($_POST['score'] ?? '');
$maxScoreInput = trim($_POST['max_score'] ?? '');
$remarks = trim($_POST['remarks'] ?? '');

$score = filter_var($scoreInput, FILTER_VALIDATE_FLOAT);
$max_score = filter_var($maxScoreInput, FILTER_VALIDATE_FLOAT);

if (
    !$id ||
    !$student_id ||
    !$course_id ||
    $assessment_name === '' ||
    $score === false ||
    $max_score === false ||
    $score < 0 ||
    $max_score <= 0 ||
    $score > $max_score
) {
    set_flash('error', 'Please enter valid grade information.');
    redirect('grades/index.php');
}

if (strlen($assessment_name) > 100 || strlen($remarks) > 255) {
    set_flash('error', 'Assessment name or remarks are too long.');
    redirect('grades/edit.php?id=' . $id);
}

try {
    // Check that the grade exists.
    $checkGrade = $pdo->prepare("
        SELECT id
        FROM grades
        WHERE id = :id
        LIMIT 1
    ");

    $checkGrade->execute(['id' => $id]);

    if (!$checkGrade->fetch()) {
        set_flash('error', 'Grade record not found.');
        redirect('grades/index.php');
    }

    // Check student availability.
    $checkStudent = $pdo->prepare("
        SELECT id
        FROM students
        WHERE id = :id
          AND archived_at IS NULL
        LIMIT 1
    ");

    $checkStudent->execute(['id' => $student_id]);

    if (!$checkStudent->fetch()) {
        set_flash('error', 'Selected student is not available.');
        redirect('grades/edit.php?id=' . $id);
    }

    // Check course availability.
    $checkCourse = $pdo->prepare("
        SELECT id
        FROM courses
        WHERE id = :id
          AND archived_at IS NULL
        LIMIT 1
    ");

    $checkCourse->execute(['id' => $course_id]);

    if (!$checkCourse->fetch()) {
        set_flash('error', 'Selected course is not available.');
        redirect('grades/edit.php?id=' . $id);
    }

    // Update grade.
    $stmt = $pdo->prepare("
        UPDATE grades
        SET
            student_id = :student_id,
            course_id = :course_id,
            assessment_name = :assessment_name,
            score = :score,
            max_score = :max_score,
            remarks = :remarks
        WHERE id = :id
    ");

    $stmt->execute([
        'student_id' => $student_id,
        'course_id' => $course_id,
        'assessment_name' => $assessment_name,
        'score' => $score,
        'max_score' => $max_score,
        'remarks' => $remarks !== '' ? $remarks : null,
        'id' => $id
    ]);

    set_flash('success', 'Grade updated successfully.');
    redirect('grades/index.php');

} catch (PDOException $e) {
    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        set_flash(
            'error',
            'This assessment already exists for the selected student and course.'
        );
    } else {
        set_flash('error', 'Unable to update grade. Please try again.');
    }

    redirect('grades/edit.php?id=' . $id);
}