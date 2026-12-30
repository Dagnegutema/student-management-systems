<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$fullName = 'System Administrator';
$email = 'admin@example.com';

/*
|--------------------------------------------------------------------------
| Change this temporary password before running.
|--------------------------------------------------------------------------
*/

$password = 'ChangeThisPassword123!';

$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

try {

    $stmt = $pdo->prepare(
        "INSERT INTO users
        (full_name, email, password, role, status)
        VALUES
        (:full_name, :email, :password, 'admin', 'active')"
    );

    $stmt->execute([
        'full_name' => $fullName,
        'email' => $email,
        'password' => $hashedPassword
    ]);

    echo 'Admin account created successfully.';

} catch (PDOException $e) {

    error_log($e->getMessage());

    echo 'Admin account could not be created. Check whether the email already exists.';

}