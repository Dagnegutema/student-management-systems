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

if (!$id) {
    set_flash('error', 'Invalid grade ID.');
    redirect('grades/index.php');
}

try {
    $stmt = $pdo->prepare("
        DELETE FROM grades
        WHERE id = :id
    ");

    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Grade deleted successfully.');
    } else {
        set_flash('error', 'Grade record not found.');
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    set_flash('error', 'Unable to delete grade. Please try again.');
}

redirect('grades/index.php');