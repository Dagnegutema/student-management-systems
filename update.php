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

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'Invalid student ID.');
    redirect('students/index.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request. Please try again.');
    redirect('students/edit.php?id=' . $id);
}

$student_id = trim($_POST['student_id'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$gender = $_POST['gender'] ?? '';
$department_id = $_POST['department_id'] ?? '';
$status = $_POST['status'] ?? '';

if (
    $student_id === '' ||
    $first_name === '' ||
    $last_name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($gender, ['Male', 'Female', 'Other'], true) ||
    !in_array($status, ['active', 'inactive', 'graduated'], true) ||
    ($department_id !== '' &&
        (!ctype_digit((string) $department_id) ||
            (int) $department_id < 1))
) {
    set_flash('error', 'Please provide valid student information.');
    redirect('students/edit.php?id=' . $id);
}

try {

    $stmt = $pdo->prepare(
        "UPDATE students
         SET student_id = :student_id,
             first_name = :first_name,
             last_name = :last_name,
             email = :email,
             phone = :phone,
             gender = :gender,
             department_id = :department_id,
             status = :status
         WHERE id = :id
         AND archived_at IS NULL"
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
            : null,
        'status' => $status,
        'id' => $id
    ]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Student updated successfully.');
    } else {
        set_flash('error', 'No changes made or student not found.');
    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    set_flash(
        'error',
        'Student could not be updated. Student ID or email may already exist.'
    );
}

redirect('students/index.php');
