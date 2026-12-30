<?php

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';

/*
|--------------------------------------------------------------------------
| Already Logged In
|--------------------------------------------------------------------------
*/

if (is_logged_in()) {
    redirect('dashboard.php');
}

/*
|--------------------------------------------------------------------------
| Login Processing
|--------------------------------------------------------------------------
*/

if (is_post()) {

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid request. Please refresh and try again.';

    } else {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $error = 'Please enter a valid email address.';

        } elseif ($password === '') {

            $error = 'Please enter your password.';

        } else {

            $stmt = $pdo->prepare(
                "SELECT id, full_name, email, password, role, status
                 FROM users
                 WHERE email = :email
                 LIMIT 1"
            );

            $stmt->execute([
                'email' => $email
            ]);

            $user = $stmt->fetch();

            if (
                $user &&
                $user['status'] === 'active' &&
                password_verify($password, $user['password'])
            ) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];

                regenerate_csrf_token();

                redirect('dashboard.php');

            } else {

                $error = 'Incorrect email or password.';

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | <?= e(APP_NAME) ?></title>

    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">

    <link rel="stylesheet" href="<?= e(url('assets/css/components.css')) ?>">

</head>

<body>

    <main class="login-container">

        <section class="login-card">

            <div class="login-header">

                <h1><?= e(APP_NAME) ?></h1>

                <p>Sign in to your account</p>

            </div>

            <?php if ($error !== ''): ?>

                <div class="alert alert-error">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="" data-validate>

                <?= csrf_field() ?>

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email"
                        value="<?= e($_POST['email'] ?? '') ?>" required autocomplete="email">

                </div>

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="Enter your password" required autocomplete="current-password">

                </div>

                <button type="submit" class="btn btn-primary login-button">

                    Sign In

                </button>

            </form>

            <div class="login-footer">

                <p>
                    Student Management System
                </p>

            </div>

        </section>

    </main>

</body>

</html>