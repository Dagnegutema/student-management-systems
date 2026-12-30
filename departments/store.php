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

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request. Please try again.');
    redirect('departments/create.php');
}

$department_name = trim($_POST['department_name'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($department_name === '' || mb_strlen($department_name) > 150) {
    set_flash('error', 'Please enter a valid department name.');
    redirect('departments/create.php');
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO departments
            (department_name, description)
         VALUES
            (:department_name, :description)"
    );

    $stmt->execute([
        'department_name' => $department_name,
        'description' => $description !== '' ? $description : null
    ]);

    set_flash('success', 'Department created successfully.');
    redirect('departments/index.php');

} catch (PDOException $e) {
    error_log($e->getMessage());

    set_flash(
        'error',
        'Department could not be saved. It may already exist.'
    );

    redirect('departments/create.php');
}
