
<?php

$current_page = basename($_SERVER['PHP_SELF'] ?? '');

$current_path = trim(
    str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? ''),
    '/'
);

$menu_items = [
    ['label' => 'Dashboard', 'url' => 'dashboard.php', 'icon' => '▦', 'file' => 'dashboard.php'],
    ['label' => 'Students', 'url' => 'students/index.php', 'icon' => '♙', 'folder' => 'students'],
    ['label' => 'Departments', 'url' => 'departments/index.php', 'icon' => '▤', 'folder' => 'departments'],
    ['label' => 'Teachers', 'url' => 'teachers/index.php', 'icon' => '♟', 'folder' => 'teachers'],
    ['label' => 'Courses', 'url' => 'courses/index.php', 'icon' => '▣', 'folder' => 'courses'],
    ['label' => 'Enrollments', 'url' => 'enrollments/index.php', 'icon' => '▧', 'folder' => 'enrollments'],
    ['label' => 'Grades', 'url' => 'grades/index.php', 'icon' => '✎', 'folder' => 'grades'],
    ['label' => 'Attendance', 'url' => 'attendance/index.php', 'icon' => '◷', 'folder' => 'attendance'],
    ['label' => 'Reports', 'url' => 'reports/index.php', 'icon' => '▥', 'folder' => 'reports'],
    ['label' => 'Settings', 'url' => 'settings/index.php', 'icon' => '⚙', 'folder' => 'settings'],
];

?>

<aside class="app-sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-logo">SM</div>
        <div>
            <h2>Student MS</h2>
            <small>Management System</small>
        </div>
    </div>

    <div class="sidebar-heading">
        <h3>MAIN MENU</h3>
    </div>

    <ul class="sidebar-menu">

        <?php foreach ($menu_items as $item): ?>

            <?php
            $is_active = false;

            if (isset($item['file'])) {
                $is_active = ($current_page === $item['file']);
            } elseif (isset($item['folder'])) {
                $is_active = strpos(
                    $current_path,
                    $item['folder'] . '/'
                ) !== false;
            }
            ?>

            <li>
                <a
                    href="<?= e(url($item['url'])) ?>"
                    class="<?= $is_active ? 'active' : '' ?>"
                    <?= $is_active ? 'aria-current="page"' : '' ?>
                >
                    <span class="menu-icon">
                        <?= e($item['icon']) ?>
                    </span>

                    <span class="menu-label">
                        <?= e($item['label']) ?>
                    </span>

                    <?php if ($is_active): ?>
                        <span class="active-indicator"></span>
                    <?php endif; ?>
                </a>
            </li>

        <?php endforeach; ?>

    </ul>

    <div class="sidebar-bottom">
        <div class="sidebar-help">
            <span class="help-icon">ⓘ</span>
            <div>
                <strong>Need Help?</strong>
                <small>Contact administrator</small>
            </div>
        </div>
    </div>

</aside>
