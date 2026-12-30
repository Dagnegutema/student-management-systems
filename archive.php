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
    redirect('students/index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'Invalid student ID.');
    redirect('students/index.php');
}

try {

    $stmt = $pdo->prepare(
        "UPDATE students
         SET archived_at = NOW()
         WHERE id = :id
         AND archived_at IS NULL"
    );

    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Student archived successfully.');
    } else {
        set_flash('error', 'Student not found or already archived.');
    }

} catch (PDOException $e) {

    error_log($e->getMessage());
    set_flash('error', 'Could not archive student.');

}

redirect('students/index.php');
