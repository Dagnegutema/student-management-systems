<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Teachers Management';

$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT
        t.id,
        t.first_name,
        t.last_name,
        t.email,
        t.phone,
        t.created_at,
        d.department_name
    FROM teachers t
    LEFT JOIN departments d
        ON t.department_id = d.id
       AND d.archived_at IS NULL
    WHERE t.archived_at IS NULL
";

$params = [];

if ($search !== '') {
    $sql .= "
        AND (
            t.first_name LIKE :first_name
            OR t.last_name LIKE :last_name
            OR t.email LIKE :email
        )
    ";

    $keyword = '%' . $search . '%';

    $params = [
        'first_name' => $keyword,
        'last_name' => $keyword,
        'email' => $keyword,
    ];
}

$sql .= " ORDER BY t.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$teachers = $stmt->fetchAll();

$totalTeachers = count($teachers);
$assignedTeachers = 0;
$unassignedTeachers = 0;
$totalDepartments = [];

foreach ($teachers as $teacher) {
    if (!empty($teacher['department_name'])) {
        $assignedTeachers++;
        $totalDepartments[$teacher['department_name']] = true;
    } else {
        $unassignedTeachers++;
    }
}

$departmentCount = count($totalDepartments);

$success = get_flash('success');
$error = get_flash('error');

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<main class="main-content teachers-page">

    <!-- Hero Section -->
    <section class="teachers-hero">

        <div class="teachers-hero-content">

            <span class="teachers-eyebrow">
                ACADEMIC STAFF MANAGEMENT
            </span>

            <h1>Teachers Management</h1>

            <p>
                Manage teaching staff, organize department assignments,
                and maintain teacher information in one place.
            </p>

            <div class="teachers-hero-actions">

                <a href="<?= e(url('teachers/create.php')) ?>" class="teacher-btn teacher-btn-light">
                    <i class="fas fa-plus"></i>
                    Add New Teacher
                </a>

                <a href="<?= e(url('teachers/archived.php')) ?>" class="teacher-btn teacher-btn-outline">
                    <i class="fas fa-box-archive"></i>
                    Archived Teachers
                </a>

            </div>

        </div>

        <div class="teachers-hero-icon" aria-hidden="true">
            <i class="fas fa-chalkboard-user"></i>
        </div>

    </section>

    <!-- Alerts -->
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <!-- Statistics -->
    <section class="teacher-stats">

        <article class="teacher-stat-card">

            <div class="teacher-stat-icon teacher-stat-blue">
                <i class="fas fa-chalkboard-user"></i>
            </div>

            <div>
                <span>Total Teachers</span>
                <h2>
                    <?= $totalTeachers ?>
                </h2>
                <small>Registered teachers</small>
            </div>

        </article>

        <article class="teacher-stat-card">

            <div class="teacher-stat-icon teacher-stat-green">
                <i class="fas fa-user-check"></i>
            </div>

            <div>
                <span>Assigned Teachers</span>
                <h2>
                    <?= $assignedTeachers ?>
                </h2>
                <small>Department assigned</small>
            </div>

        </article>

        <article class="teacher-stat-card">

            <div class="teacher-stat-icon teacher-stat-orange">
                <i class="fas fa-user-clock"></i>
            </div>

            <div>
                <span>Unassigned Teachers</span>
                <h2>
                    <?= $unassignedTeachers ?>
                </h2>
                <small>Without department</small>
            </div>

        </article>

        <article class="teacher-stat-card">

            <div class="teacher-stat-icon teacher-stat-purple">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <span>Departments</span>
                <h2>
                    <?= $departmentCount ?>
                </h2>
                <small>Represented departments</small>
            </div>

        </article>

    </section>

    <!-- Teachers Table -->
    <section class="teacher-content-card">

        <div class="teacher-content-header">

            <div>
                <h2>All Teachers</h2>
                <p>View and manage registered teaching staff.</p>
            </div>

            <span class="teacher-record-count">
                <?= $totalTeachers ?> Records
            </span>

        </div>

        <!-- Search -->
        <form method="GET" action="<?= e(url('teachers/index.php')) ?>" class="teacher-search-form">

            <div class="teacher-search-box">

                <i class="fas fa-search"></i>

                <input type="search" name="search" placeholder="Search by teacher name or email..."
                    value="<?= e($search) ?>" aria-label="Search teachers">

            </div>

            <button type="submit" class="teacher-search-btn">
                Search
            </button>

            <?php if ($search !== ''): ?>

                <a href="<?= e(url('teachers/index.php')) ?>" class="teacher-reset-btn">
                    <i class="fas fa-rotate-left"></i>
                    Reset
                </a>

            <?php endif; ?>

        </form>

        <!-- Table -->
        <div class="teacher-table-wrapper">

            <table class="teacher-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Teacher Information</th>
                        <th>Email Address</th>
                        <th>Phone Number</th>
                        <th>Department</th>
                        <th>Joined Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($teachers)): ?>

                        <?php foreach ($teachers as $index => $teacher): ?>

                            <?php
                            $fullName = trim(
                                $teacher['first_name'] . ' ' . $teacher['last_name']
                            );

                            $initials = strtoupper(
                                substr($teacher['first_name'], 0, 1) .
                                substr($teacher['last_name'], 0, 1)
                            );
                            ?>

                            <tr>

                                <td>
                                    <span class="teacher-row-number">
                                        <?= $index + 1 ?>
                                    </span>
                                </td>

                                <td>

                                    <div class="teacher-profile-cell">

                                        <div class="teacher-avatar">
                                            <?= e($initials) ?>
                                        </div>

                                        <div>
                                            <strong>
                                                <?= e($fullName) ?>
                                            </strong>

                                            <small>
                                                Teacher ID:
                                                #
                                                <?= (int) $teacher['id'] ?>
                                            </small>
                                        </div>

                                    </div>

                                </td>

                                <td>
                                    <span class="teacher-email">
                                        <i class="fas fa-envelope"></i>
                                        <?= e($teacher['email']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="teacher-phone">
                                        <?= e($teacher['phone'] ?: 'Not provided') ?>
                                    </span>
                                </td>

                                <td>

                                    <?php if (!empty($teacher['department_name'])): ?>

                                        <span class="teacher-department">
                                            <i class="fas fa-building"></i>
                                            <?= e($teacher['department_name']) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="teacher-unassigned">
                                            Not assigned
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <span class="teacher-date">
                                        <?= e(
                                            $teacher['created_at']
                                            ? date('M d, Y', strtotime($teacher['created_at']))
                                            : 'N/A'
                                        ) ?>
                                    </span>
                                </td>

                                <td>

                                    <div class="teacher-actions">

                                        <a href="<?= e(url('teachers/edit.php?id=' . (int) $teacher['id'])) ?>"
                                            class="teacher-action-btn teacher-edit-btn" title="Edit teacher"
                                            aria-label="Edit <?= e($fullName) ?>">
                                            <i class="fas fa-pen"></i>
                                        </a>

                                        <form method="POST" action="<?= e(url('teachers/archive.php')) ?>"
                                            onsubmit="return confirm('Are you sure you want to archive this teacher?');">

                                            <?= csrf_field() ?>

                                            <input type="hidden" name="id" value="<?= (int) $teacher['id'] ?>">

                                            <button type="submit" class="teacher-action-btn teacher-archive-btn"
                                                title="Archive teacher" aria-label="Archive <?= e($fullName) ?>">
                                                <i class="fas fa-box-archive"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">

                                <div class="teacher-empty-state">

                                    <div class="teacher-empty-icon">
                                        <i class="fas fa-chalkboard-user"></i>
                                    </div>

                                    <h3>No Teachers Found</h3>

                                    <p>
                                        <?= $search !== ''
                                            ? 'Try another search keyword.'
                                            : 'Start by adding your first teacher.' ?>
                                    </p>

                                    <?php if ($search === ''): ?>

                                        <a href="<?= e(url('teachers/create.php')) ?>" class="teacher-search-btn">
                                            <i class="fas fa-plus"></i>
                                            Add Teacher
                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="teacher-table-footer">

            <span>
                Showing
                <?= $totalTeachers ?> teacher(s)
            </span>

            <span>
                Student Management System
            </span>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>