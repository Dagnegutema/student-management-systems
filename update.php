<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('teachers/index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'Invalid teacher ID.');
    redirect('teachers/index.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request. Please try again.');
    redirect('teachers/edit.php?id=' . $id);
}

$teacher_id = trim($_POST['teacher_id'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$specialization = trim($_POST['specialization'] ?? '');
$department_id = $_POST['department_id'] ?? '';
$status = $_POST['status'] ?? '';

if (
    $teacher_id === '' ||
    $first_name === '' ||
    $last_name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($status, ['active', 'inactive'], true) ||
    ($department_id !== '' &&
        (!ctype_digit((string) $department_id) ||
            (int) $department_id < 1))
) {
    set_flash('error', 'Please provide valid teacher information.');
    redirect('teachers/edit.php?id=' . $id);
}

try {
    $stmt = $pdo->prepare(
        "UPDATE teachers
         SET teacher_id = :teacher_id,
             first_name = :first_name,
             last_name = :last_name,
             email = :email,
             phone = :phone,
             specialization = :specialization,
             department_id = :department_id,
             status = :status
         WHERE id = :id
         AND archived_at IS NULL"
    );

    $stmt->execute([
        'teacher_id' => $teacher_id,
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'phone' => $phone !== '' ? $phone : null,
        'specialization' => $specialization !== '' ? $specialization : null,
        'department_id' => $department_id !== '' ? (int) $department_id : null,
        'status' => $status,
        'id' => $id
    ]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Teacher updated successfully.');
    } else {
        set_flash('error', 'No changes made or teacher not found.');
    }

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash(
        'error',
        'Teacher could not be updated. Teacher ID or email may already exist.'
    );
}

redirect('teachers/index.php');
