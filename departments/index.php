<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Departments Management';

$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT
        d.id,
        d.department_name,
        d.description,
        d.status,
        d.created_at,
        COUNT(s.id) AS total_students
    FROM departments d
    LEFT JOIN students s
        ON s.department_id = d.id
        AND s.archived_at IS NULL
    WHERE d.archived_at IS NULL
";

$params = [];

if ($search !== '') {
    $sql .= " AND d.department_name LIKE :search";
    $params['search'] = '%' . $search . '%';
}

$sql .= "
    GROUP BY
        d.id,
        d.department_name,
        d.description,
        d.status,
        d.created_at
    ORDER BY d.id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$departments = $stmt->fetchAll();

$totalDepartments = count($departments);
$totalStudents = 0;
$activeDepartments = 0;
$inactiveDepartments = 0;

foreach ($departments as $department) {
    $totalStudents += (int) $department['total_students'];

    if (strtolower((string) $department['status']) === 'active') {
        $activeDepartments++;
    } else {
        $inactiveDepartments++;
    }
}

$success = get_flash('success');
$error = get_flash('error');

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<main class="main-content departments-page">

    <section class="departments-hero">
        <div class="departments-hero-content">
            <span class="departments-eyebrow">ACADEMIC MANAGEMENT</span>

            <h1>Departments Management</h1>

            <p>
                Organize academic departments, monitor student distribution,
                and manage department information.
            </p>

            <div class="departments-hero-actions">
                <a href="<?= e(url('departments/create.php')) ?>" class="department-btn department-btn-light">
                    <span>+</span> Add New Department
                </a>

                <a href="<?= e(url('departments/archived.php')) ?>" class="department-btn department-btn-outline">
                    Archived Departments
                </a>
            </div>
        </div>

        <div class="departments-hero-icon" aria-hidden="true">
            <i class="fas fa-building-columns"></i>
        </div>
    </section>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <section class="department-stats">

        <article class="department-stat-card">
            <div class="department-stat-icon stat-blue">
                <i class="fas fa-building"></i>
            </div>
            <div>
                <span>Total Departments</span>
                <h2>
                    <?= $totalDepartments ?>
                </h2>
                <small>Departments found</small>
            </div>
        </article>

        <article class="department-stat-card">
            <div class="department-stat-icon stat-green">
                <i class="fas fa-circle-check"></i>
            </div>
            <div>
                <span>Active Departments</span>
                <h2>
                    <?= $activeDepartments ?>
                </h2>
                <small>Currently active</small>
            </div>
        </article>

        <article class="department-stat-card">
            <div class="department-stat-icon stat-orange">
                <i class="fas fa-circle-pause"></i>
            </div>
            <div>
                <span>Inactive Departments</span>
                <h2>
                    <?= $inactiveDepartments ?>
                </h2>
                <small>Currently inactive</small>
            </div>
        </article>

        <article class="department-stat-card">
            <div class="department-stat-icon stat-purple">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <span>Total Students</span>
                <h2>
                    <?= $totalStudents ?>
                </h2>
                <small>Across listed departments</small>
            </div>
        </article>

    </section>

    <section class="department-content-card">

        <div class="department-content-header">
            <div>
                <h2>All Departments</h2>
                <p>View, search and manage academic departments.</p>
            </div>

            <span class="department-count">
                <?= $totalDepartments ?> Records
            </span>
        </div>

        <form method="GET" action="<?= e(url('departments/index.php')) ?>" class="department-search-form">

            <div class="department-search-box">
                <i class="fas fa-search"></i>

                <input type="search" name="search" placeholder="Search department name..." value="<?= e($search) ?>"
                    aria-label="Search departments">
            </div>

            <button type="submit" class="department-search-btn">
                Search
            </button>

            <?php if ($search !== ''): ?>
                <a href="<?= e(url('departments/index.php')) ?>" class="department-reset-btn">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            <?php endif; ?>

        </form>

        <div class="department-table-wrapper">

            <table class="department-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Department</th>
                        <th>Description</th>
                        <th>Students</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($departments)): ?>

                        <?php foreach ($departments as $index => $department): ?>

                            <?php
                            $status = strtolower((string) $department['status']);

                            $statusClass = match ($status) {
                                'active' => 'department-status-active',
                                'inactive' => 'department-status-inactive',
                                default => 'department-status-default',
                            };
                            ?>

                            <tr>

                                <td>
                                    <span class="department-row-number">
                                        <?= $index + 1 ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="department-name-cell">
                                        <div class="department-name-icon">
                                            <i class="fas fa-building"></i>
                                        </div>

                                        <div>
                                            <strong>
                                                <?= e($department['department_name']) ?>
                                            </strong>
                                            <small>
                                                Department ID:
                                                #
                                                <?= (int) $department['id'] ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="department-description">
                                        <?= e($department['description'] ?: 'No description available') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="department-student-count">
                                        <i class="fas fa-users"></i>
                                        <?= (int) $department['total_students'] ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="department-status <?= $statusClass ?>">
                                        <span></span>
                                        <?= e(ucfirst($status)) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="department-date">
                                        <?= e(
                                            $department['created_at']
                                            ? date('M d, Y', strtotime($department['created_at']))
                                            : 'N/A'
                                        ) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="department-actions">

                                        <a href="<?= e(url('departments/edit.php?id=' . (int) $department['id'])) ?>"
                                            class="department-action-btn edit-action" title="Edit department">
                                            <i class="fas fa-pen"></i>
                                        </a>

                                        <form method="POST" action="<?= e(url('departments/archive.php')) ?>"
                                            onsubmit="return confirm('Are you sure you want to archive this department?');">
                                            <?= csrf_field() ?>

                                            <input type="hidden" name="id" value="<?= (int) $department['id'] ?>">

                                            <button type="submit" class="department-action-btn archive-action"
                                                title="Archive department">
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
                                <div class="department-empty-state">
                                    <div class="department-empty-icon">
                                        <i class="fas fa-building"></i>
                                    </div>

                                    <h3>No Departments Found</h3>

                                    <p>
                                        <?= $search !== ''
                                            ? 'Try another search keyword.'
                                            : 'Start by adding your first academic department.' ?>
                                    </p>

                                    <?php if ($search === ''): ?>
                                        <a href="<?= e(url('departments/create.php')) ?>" class="department-search-btn">
                                            + Add Department
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="department-table-footer">
            <span>
                Showing
                <?= $totalDepartments ?> department(s)
            </span>

            <span>
                Student Management System
            </span>
        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>