<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'System Settings';

$errors = [];
$success = '';

$settings = [
    'app_name' => 'Student Management System',
    'admin_email' => '',
    'timezone' => 'Africa/Addis_Ababa'
];

$stmt = $pdo->query(
    "SELECT setting_key, setting_value FROM settings"
);

foreach ($stmt->fetchAll() as $row) {
    if (array_key_exists($row['setting_key'], $settings)) {
        $settings[$row['setting_key']] = $row['setting_value'] ?? '';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid security token. Please refresh the page.';
    } else {

        $appName = trim($_POST['app_name'] ?? '');
        $adminEmail = trim($_POST['admin_email'] ?? '');
        $timezone = trim($_POST['timezone'] ?? '');

        $settings = [
            'app_name' => $appName,
            'admin_email' => $adminEmail,
            'timezone' => $timezone
        ];

        if ($appName === '') {
            $errors[] = 'Application name is required.';
        }

        if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }

        if (!in_array($timezone, timezone_identifiers_list(), true)) {
            $errors[] = 'Select a valid timezone.';
        }

        if (!$errors) {
            $stmt = $pdo->prepare(
                "INSERT INTO settings (setting_key, setting_value)
                 VALUES (:setting_key, :setting_value)
                 ON DUPLICATE KEY UPDATE
                 setting_value = VALUES(setting_value)"
            );

            foreach ($settings as $key => $value) {
                $stmt->execute([
                    'setting_key' => $key,
                    'setting_value' => $value
                ]);
            }

            $success = 'System settings updated successfully.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<main class="settings-page">

    <section class="settings-hero">
        <div>
            <span class="settings-eyebrow">SYSTEM CONTROL</span>
            <h1>System Settings</h1>
            <p>Manage your application configuration and preferences.</p>
        </div>

        <div class="settings-hero-icon">
            <i class="fas fa-sliders-h"></i>
        </div>
    </section>

    <?php if ($success): ?>
        <div class="settings-alert success">
            <i class="fas fa-check-circle"></i>
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <div class="settings-alert error">
            <i class="fas fa-exclamation-circle"></i>
            <?= e($error) ?>
        </div>
    <?php endforeach; ?>

    <section class="settings-card">

        <div class="settings-card-heading">
            <div class="settings-heading-icon">
                <i class="fas fa-cog"></i>
            </div>

            <div>
                <h2>General Configuration</h2>
                <p>Update your system information.</p>
            </div>
        </div>

        <form method="POST" action="">
            <?= csrf_field() ?>

            <div class="settings-form-grid">

                <div class="settings-field">
                    <label for="app_name">Application Name</label>
                    <input type="text" id="app_name" name="app_name" value="<?= e($settings['app_name']) ?>"
                        maxlength="100" required>
                </div>

                <div class="settings-field">
                    <label for="admin_email">Administrator Email</label>
                    <input type="email" id="admin_email" name="admin_email" value="<?= e($settings['admin_email']) ?>"
                        required>
                </div>

                <div class="settings-field">
                    <label for="timezone">System Timezone</label>
                    <select id="timezone" name="timezone" required>
                        <?php
                        $timezones = [
                            'Africa/Addis_Ababa',
                            'Africa/Nairobi',
                            'Africa/Cairo',
                            'Europe/London',
                            'Asia/Dubai',
                            'America/New_York'
                        ];
                        ?>

                        <?php foreach ($timezones as $zone): ?>
                            <option value="<?= e($zone) ?>" <?= $settings['timezone'] === $zone ? 'selected' : '' ?>>
                                <?= e($zone) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>

            <div class="settings-form-footer">
                <button type="submit" class="settings-save-btn">
                    <i class="fas fa-save"></i>
                    Save Settings
                </button>
            </div>

        </form>
    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>