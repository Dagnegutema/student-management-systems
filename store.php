<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('students/index.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request. Please try again.');
    redirect('students/create.php');
}

$student_id = trim($_POST['student_id'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$gender = $_POST['gender'] ?? '';
$department_id = $_POST['department_id'] ?? '';

if (
    $student_id === '' ||
    $first_name === '' ||
    $last_name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($gender, ['Male', 'Female', 'Other'], true)
) {
    set_flash('error', 'Please provide valid student information.');
    redirect('students/create.php');
}

try {

    $stmt = $pdo->prepare(
        "INSERT INTO students
        (
            student_id,
            first_name,
            last_name,
            email,
            phone,
            gender,
            department_id
        )
        VALUES
        (
            :student_id,
            :first_name,
            :last_name,
            :email,
            :phone,
            :gender,
            :department_id
        )"
    );

    $stmt->execute([
        'student_id' => $student_id,
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'phone' => $phone !== '' ? $phone : null,
        'gender' => $gender,
        'department_id' => $department_id !== ''
            ? (int) $department_id
            : null
    ]);

    set_flash('success', 'Student registered successfully.');
    redirect('students/index.php');

} catch (PDOException $e) {

    error_log($e->getMessage());

    set_flash(
        'error',
        'Student could not be saved. Student ID or email may already exist.'
    );

    redirect('students/create.php');
}
