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
    redirect('teachers/index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'Invalid teacher ID.');
    redirect('teachers/index.php');
}

try {
    $stmt = $pdo->prepare(
        "UPDATE teachers
         SET archived_at = NOW()
         WHERE id = :id
         AND archived_at IS NULL"
    );

    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Teacher archived successfully.');
    } else {
        set_flash('error', 'Teacher not found or already archived.');
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    set_flash('error', 'Unable to archive this teacher.');
}

redirect('teachers/index.php');
