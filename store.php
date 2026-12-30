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

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request. Please try again.');
    redirect('teachers/create.php');
}

$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$department_id = $_POST['department_id'] ?? '';

if (
    $first_name === '' ||
    $last_name === '' ||
    strlen($first_name) > 100 ||
    strlen($last_name) > 100 ||
    strlen($email) > 150 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($phone) > 20 ||
    ($department_id !== '' &&
        (!ctype_digit((string) $department_id) ||
            (int) $department_id < 1))
) {
    set_flash('error', 'Please provide valid teacher information.');
    redirect('teachers/create.php');
}

try {
    if ($department_id !== '') {
        $check = $pdo->prepare(
            "SELECT id FROM departments
             WHERE id = :id
             AND status = 'active'
             AND archived_at IS NULL"
        );

        $check->execute(['id' => (int) $department_id]);

        if (!$check->fetch()) {
            set_flash('error', 'Please select a valid active department.');
            redirect('teachers/create.php');
        }
    }

    $stmt = $pdo->prepare(
        "INSERT INTO teachers
            (first_name, last_name, email, phone, department_id)
         VALUES
            (:first_name, :last_name, :email, :phone, :department_id)"
    );

    $stmt->execute([
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'phone' => $phone !== '' ? $phone : null,
        'department_id' => $department_id !== ''
            ? (int) $department_id
            : null
    ]);

    set_flash('success', 'Teacher registered successfully.');
    redirect('teachers/index.php');

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash(
        'error',
        'Teacher could not be saved. The email may already exist.'
    );

    redirect('teachers/create.php');
}
