<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('departments/index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'Invalid department ID.');
    redirect('departments/index.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request. Please try again.');
    redirect('departments/edit.php?id=' . $id);
}

$department_name = trim($_POST['department_name'] ?? '');
$description = trim($_POST['description'] ?? '');
$status = $_POST['status'] ?? '';

if (
    $department_name === '' ||
    mb_strlen($department_name) > 150 ||
    !in_array($status, ['active', 'inactive'], true)
) {
    set_flash('error', 'Please provide valid department information.');
    redirect('departments/edit.php?id=' . $id);
}

try {
    $stmt = $pdo->prepare(
        "UPDATE departments
         SET department_name = :department_name,
             description = :description,
             status = :status
         WHERE id = :id"
    );

    $stmt->execute([
        'department_name' => $department_name,
        'description' => $description !== '' ? $description : null,
        'status' => $status,
        'id' => $id
    ]);

    set_flash('success', 'Department updated successfully.');

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash(
        'error',
        'Department could not be updated. The name may already exist.'
    );
}

redirect('departments/index.php');
