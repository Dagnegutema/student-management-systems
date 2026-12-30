<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('students/archived.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request. Please try again.');
    redirect('students/archived.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    set_flash('error', 'Invalid student ID.');
    redirect('students/archived.php');
}

try {

    $stmt = $pdo->prepare(
        "UPDATE students
         SET archived_at = NULL
         WHERE id = :id
         AND archived_at IS NOT NULL"
    );

    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Student restored successfully.');
    } else {
        set_flash('error', 'Archived student not found.');
    }

} catch (PDOException $e) {

    error_log($e->getMessage());
    set_flash('error', 'Could not restore student.');

}

redirect('students/archived.php');
