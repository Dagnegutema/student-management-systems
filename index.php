<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Students Management';

$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT
        s.id,
        s.student_id,
        s.first_name,
        s.last_name,
        s.email,
        s.gender,
        s.status,
        d.department_name
    FROM students s
    LEFT JOIN departments d ON s.department_id = d.id
    WHERE s.archived_at IS NULL
";

$params = [];

if ($search !== '') {
    $sql .= "
        AND (
            s.student_id LIKE :student_id
            OR s.first_name LIKE :first_name
            OR s.last_name LIKE :last_name
            OR s.email LIKE :email
        )
    ";

    $keyword = '%' . $search . '%';

    $params = [
        'student_id' => $keyword,
        'first_name' => $keyword,
        'last_name' => $keyword,
        'email' => $keyword
    ];
}

$sql .= " ORDER BY s.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$students = $stmt->fetchAll();

/* Student Statistics */

$stats = [
    'total' => count($students),
    'active' => 0,
    'inactive' => 0,
    'graduated' => 0
];

foreach ($students as $student) {
    $status = strtolower($student['status']);

    if (isset($stats[$status])) {
        $stats[$status]++;
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<main class="main-content students-page">

    <!-- Hero Section -->

    <section class="students-hero">

        <div class="students-hero-content">

            <span class="students-eyebrow">
                ACADEMIC MANAGEMENT / STUDENTS
            </span>

            <h1>Student Management</h1>

            <p>
                Manage student information, monitor academic records,
                and keep your institution's student database organized.
            </p>

            <div class="students-hero-actions">

                <a href="<?= e(url('students/create.php')) ?>" class="students-primary-btn">
                    <span>+</span>
                    Add New Student
                </a>

                <a href="<?= e(url('students/archived.php')) ?>" class="students-outline-btn">
                    Archived Students
                </a>

            </div>

        </div>

        <div class="students-hero-decoration"></div>

    </section>

    <!-- Statistics -->

    <section class="students-stats-grid">

        <article class="students-stat-card student-stat-total">
            <div class="students-stat-icon">♙</div>
            <div>
                <span>Total Students</span>
                <h2>
                    <?= number_format($stats['total']) ?>
                </h2>
                <small>Matching student records</small>
            </div>
        </article>

        <article class="students-stat-card student-stat-active">
            <div class="students-stat-icon">✓</div>
            <div>
                <span>Active Students</span>
                <h2>
                    <?= number_format($stats['active']) ?>
                </h2>
                <small>Currently active</small>
            </div>
        </article>

        <article class="students-stat-card student-stat-inactive">
            <div class="students-stat-icon">◷</div>
            <div>
                <span>Inactive Students</span>
                <h2>
                    <?= number_format($stats['inactive']) ?>
                </h2>
                <small>Inactive records</small>
            </div>
        </article>

        <article class="students-stat-card student-stat-graduated">
            <div class="students-stat-icon">★</div>
            <div>
                <span>Graduated</span>
                <h2>
                    <?= number_format($stats['graduated']) ?>
                </h2>
                <small>Graduated students</small>
            </div>
        </article>

    </section>

    <!-- Students Table -->

    <section class="students-content-card">

        <div class="students-content-header">

            <div>
                <span class="students-section-label">
                    STUDENT DIRECTORY
                </span>

                <h2>Registered Students</h2>

                <p>
                    View, search and manage student information.
                </p>
            </div>

            <div class="students-record-count">
                <?= number_format($stats['total']) ?> Students
            </div>

        </div>

        <!-- Search Form -->

        <form method="GET" action="<?= e(url('students/index.php')) ?>" class="students-toolbar">

            <div class="students-search-box">

                <span class="students-search-icon">⌕</span>

                <input type="search" name="search" placeholder="Search by student ID, name or email..."
                    value="<?= e($search) ?>" aria-label="Search students">

            </div>

            <button type="submit" class="students-search-btn">
                Search
            </button>

            <a href="<?= e(url('students/index.php')) ?>" class="students-reset-btn">
                Reset
            </a>

        </form>

        <!-- Table -->

        <div class="students-table-wrapper">

            <table class="students-modern-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Student Information</th>
                        <th>Email Address</th>
                        <th>Gender</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($students)): ?>

                        <?php foreach ($students as $index => $student): ?>

                            <?php
                            $status = strtolower($student['status']);

                            $statusClass = match ($status) {
                                'active' => 'student-status-active',
                                'inactive' => 'student-status-inactive',
                                'graduated' => 'student-status-graduated',
                                default => 'student-status-default'
                            };
                            ?>

                            <tr>

                                <td>
                                    <span class="students-row-number">
                                        <?= $index + 1 ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="students-person">

                                        <div class="students-avatar">
                                            <?= e(strtoupper(substr($student['first_name'], 0, 1))) ?>
                                        </div>

                                        <div class="students-person-details">

                                            <strong>
                                                <?= e($student['first_name'] . ' ' . $student['last_name']) ?>
                                            </strong>

                                            <small>
                                                ID:
                                                <?= e($student['student_id']) ?>
                                            </small>

                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="students-email">
                                        <?= e($student['email']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="students-gender">
                                        <?= e($student['gender']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="students-department">
                                        <?= e($student['department_name'] ?? 'Not assigned') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="students-status <?= e($statusClass) ?>">
                                        <span class="students-status-dot"></span>
                                        <?= e(ucfirst($status)) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="students-action-buttons">

                                        <a href="<?= e(url('students/show.php?id=' . (int) $student['id'])) ?>"
                                            class="students-view-btn">
                                            View
                                        </a>

                                        <a href="<?= e(url('students/edit.php?id=' . (int) $student['id'])) ?>"
                                            class="students-edit-btn">
                                            Edit
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="students-empty">

                                <div class="students-empty-icon">♙</div>

                                <h3>No Students Found</h3>

                                <p>
                                    No student records match your search.
                                    Try another keyword or add a new student.
                                </p>

                                <a href="<?= e(url('students/create.php')) ?>" class="students-primary-btn">
                                    + Add Student
                                </a>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="students-table-footer">
            <span>Student Management System</span>
            <span>Student Directory</span>
        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>