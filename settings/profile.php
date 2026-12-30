<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'My Profile';

$userId = $_SESSION['user_id']
    ?? $_SESSION['user']['id']
    ?? null;

if (!$userId) {
    http_response_code(403);
    exit('User session ID was not found. Check includes/auth.php.');
}

$stmt = $pdo->prepare(
    "SELECT id, full_name, email, role, status, created_at, password
     FROM users
     WHERE id = :id
     LIMIT 1"
);

$stmt->execute(['id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(404);
    exit('User account not found.');
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid security token. Please refresh the page.';
    } else {

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($fullName === '' || strlen($fullName) > 150) {
            $errors[] = 'Enter a valid full name.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }

        $checkEmail = $pdo->prepare(
            "SELECT id FROM users
             WHERE email = :email AND id != :id
             LIMIT 1"
        );

        $checkEmail->execute([
            'email' => $email,
            'id' => $userId
        ]);

        if ($checkEmail->fetch()) {
            $errors[] = 'This email address is already in use.';
        }

        $changePassword = $newPassword !== ''
            || $currentPassword !== ''
            || $confirmPassword !== '';

        if ($changePassword) {

            if (!password_verify($currentPassword, $user['password'])) {
                $errors[] = 'Current password is incorrect.';
            }

            if (strlen($newPassword) < 8) {
                $errors[] = 'New password must contain at least 8 characters.';
            }

            if ($newPassword !== $confirmPassword) {
                $errors[] = 'New passwords do not match.';
            }
        }

        if (!$errors) {

            if ($changePassword) {

                $hashedPassword = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                $update = $pdo->prepare(
                    "UPDATE users
                     SET full_name = :full_name,
                         email = :email,
                         password = :password
                     WHERE id = :id"
                );

                $update->execute([
                    'full_name' => $fullName,
                    'email' => $email,
                    'password' => $hashedPassword,
                    'id' => $userId
                ]);

            } else {

                $update = $pdo->prepare(
                    "UPDATE users
                     SET full_name = :full_name,
                         email = :email
                     WHERE id = :id"
                );

                $update->execute([
                    'full_name' => $fullName,
                    'email' => $email,
                    'id' => $userId
                ]);
            }

            $success = 'Your profile has been updated successfully.';

            $stmt->execute(['id' => $userId]);
            $user = $stmt->fetch();
        }
    }
}

$initials = strtoupper(
    substr($user['full_name'], 0, 1)
);

require_once __DIR__ . '/../includes/header.php';
?>

<main class="profile-page">

    <section class="profile-hero">
        <div>
            <span class="profile-eyebrow">ACCOUNT MANAGEMENT</span>
            <h1>My Profile</h1>
            <p>Manage your personal information and account security.</p>
        </div>

        <div class="profile-hero-icon">
            <i class="fas fa-user-circle"></i>
        </div>
    </section>

    <?php if ($success): ?>
        <div class="profile-alert success">
            <i class="fas fa-check-circle"></i>
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <div class="profile-alert error">
            <i class="fas fa-exclamation-circle"></i>
            <?= e($error) ?>
        </div>
    <?php endforeach; ?>

    <div class="profile-layout">

        <section class="profile-card profile-summary">

            <div class="profile-avatar">
                <?= e($initials) ?>
            </div>

            <h2><?= e($user['full_name']) ?></h2>
            <p><?= e($user['email']) ?></p>

            <span class="profile-role">
                <?= e(ucfirst($user['role'])) ?>
            </span>

            <div class="profile-information">
                <div>
                    <span>Account Status</span>
                    <strong><?= e(ucfirst($user['status'])) ?></strong>
                </div>

                <div>
                    <span>Member Since</span>
                    <strong>
                        <?= e(date('M d, Y', strtotime($user['created_at']))) ?>
                    </strong>
                </div>
            </div>

        </section>

        <section class="profile-card profile-edit-card">

            <div class="profile-card-heading">
                <div class="profile-heading-icon">
                    <i class="fas fa-user-edit"></i>
                </div>

                <div>
                    <h2>Edit Profile</h2>
                    <p>Update your account information.</p>
                </div>
            </div>

            <form method="POST" action="">
                <?= csrf_field() ?>

                <div class="profile-field">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" maxlength="150"
                        value="<?= e($user['full_name']) ?>" required>
                </div>

                <div class="profile-field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?= e($user['email']) ?>" required>
                </div>

                <div class="profile-password-heading">
                    <i class="fas fa-lock"></i>
                    Change Password
                </div>

                <p class="profile-password-note">
                    Leave password fields empty if you do not want to change it.
                </p>

                <div class="profile-field">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password"
                        autocomplete="current-password">
                </div>

                <div class="profile-field">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" minlength="8"
                        autocomplete="new-password">
                </div>

                <div class="profile-field">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" minlength="8"
                        autocomplete="new-password">
                </div>

                <button type="submit" class="profile-save-btn">
                    <i class="fas fa-save"></i>
                    Save Profile
                </button>

            </form>
        </section>

    </div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>