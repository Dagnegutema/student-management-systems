<?php

$current_user = $_SESSION['user'] ?? [];
$user_name = $current_user['name']
    ?? $current_user['first_name']
    ?? 'Administrator';

?>

<nav class="main-navbar">

    <div class="navbar-left">
        <div class="navbar-brand-icon">SM</div>

        <div class="navbar-brand-text">
            <strong>Student Management System</strong>
            <small>Academic Administration</small>
        </div>
    </div>

    <div class="navbar-right">

        <div class="navbar-user">
            <div class="navbar-user-avatar">
                <?= e(strtoupper(substr($user_name, 0, 1))) ?>
            </div>

            <div class="navbar-user-info">
                <strong>
                    <?= e($user_name) ?>
                </strong>
                <small>Administrator</small>
            </div>
        </div>

        <a href="<?= e(url('logout.php')) ?>" class="navbar-logout">
            <span>↪</span>
            Logout
        </a>

    </div>

</nav>