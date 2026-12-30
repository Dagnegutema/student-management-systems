<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Courses Management';

$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT
        c.id,
        c.course_code,
        c.course_name,
        c.credit_hour,
        c.created_at,
        d.department_name,
        t.first_name,
        t.last_name
    FROM courses c
    INNER JOIN departments d
        ON c.department_id = d.id
       AND d.archived_at IS NULL
    LEFT JOIN teachers t
        ON c.teacher_id = t.id
       AND t.archived_at IS NULL
    WHERE c.archived_at IS NULL
";

$params = [];

if ($search !== '') {
    $sql .= "
        AND (
            c.course_code LIKE :course_code
            OR c.course_name LIKE :course_name
            OR d.department_name LIKE :department_name
        )
    ";

    $keyword = '%' . $search . '%';

    $params = [
        'course_code' => $keyword,
        'course_name' => $keyword,
        'department_name' => $keyword,
    ];
}

$sql .= " ORDER BY c.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$courses = $stmt->fetchAll();

$totalCourses = count($courses);
$totalCredits = 0;
$assignedTeachers = 0;
$unassignedTeachers = 0;
$departments = [];

foreach ($courses as $course) {
    $totalCredits += (int) $course['credit_hour'];

    $departments[$course['department_name']] = true;

    if (!empty($course['first_name']) || !empty($course['last_name'])) {
        $assignedTeachers++;
    } else {
        $unassignedTeachers++;
    }
}

$totalDepartments = count($departments);

$success = get_flash('success');
$error = get_flash('error');

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<main class="main-content courses-page">

    <!-- Hero Section -->
    <section class="courses-hero">

        <div class="courses-hero-content">

            <span class="courses-eyebrow">
                ACADEMIC CURRICULUM MANAGEMENT
            </span>

            <h1>Courses Management</h1>

            <p>
                Organize academic courses, manage credit hours,
                assign departments, and view course information.
            </p>

            <div class="courses-hero-actions">

                <a href="<?= e(url('courses/create.php')) ?>" class="course-btn course-btn-light">
                    <i class="fas fa-plus"></i>
                    Add New Course
                </a>

            </div>

        </div>

        <div class="courses-hero-icon" aria-hidden="true">
            <i class="fas fa-book-open"></i>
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
    <section class="course-stats">

        <article class="course-stat-card">

            <div class="course-stat-icon course-stat-blue">
                <i class="fas fa-book"></i>
            </div>

            <div>
                <span>Total Courses</span>
                <h2><?= $totalCourses ?></h2>
                <small>Registered courses</small>
            </div>

        </article>

        <article class="course-stat-card">

            <div class="course-stat-icon course-stat-green">
                <i class="fas fa-clock"></i>
            </div>

            <div>
                <span>Total Credit Hours</span>
                <h2><?= $totalCredits ?></h2>
                <small>Combined credit hours</small>
            </div>

        </article>

        <article class="course-stat-card">

            <div class="course-stat-icon course-stat-orange">
                <i class="fas fa-chalkboard-user"></i>
            </div>

            <div>
                <span>Assigned Teachers</span>
                <h2><?= $assignedTeachers ?></h2>
                <small>Courses with teachers</small>
            </div>

        </article>

        <article class="course-stat-card">

            <div class="course-stat-icon course-stat-purple">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <span>Departments</span>
                <h2><?= $totalDepartments ?></h2>
                <small>Represented departments</small>
            </div>

        </article>

    </section>

    <!-- Courses Table -->
    <section class="course-content-card">

        <div class="course-content-header">

            <div>
                <h2>All Courses</h2>
                <p>View and manage academic course information.</p>
            </div>

            <span class="course-record-count">
                <?= $totalCourses ?> Records
            </span>

        </div>

        <!-- Search -->
        <form method="GET" action="<?= e(url('courses/index.php')) ?>" class="course-search-form">

            <div class="course-search-box">

                <i class="fas fa-search"></i>

                <input type="search" name="search" placeholder="Search course code, name or department..."
                    value="<?= e($search) ?>" aria-label="Search courses">

            </div>

            <button type="submit" class="course-search-btn">
                Search
            </button>

            <?php if ($search !== ''): ?>

                <a href="<?= e(url('courses/index.php')) ?>" class="course-reset-btn">
                    <i class="fas fa-rotate-left"></i>
                    Reset
                </a>

            <?php endif; ?>

        </form>

        <!-- Table -->
        <div class="course-table-wrapper">

            <table class="course-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Course Information</th>
                        <th>Credit Hours</th>
                        <th>Department</th>
                        <th>Assigned Teacher</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($courses)): ?>

                        <?php foreach ($courses as $index => $course): ?>

                            <?php
                            $teacherName = trim(
                                ($course['first_name'] ?? '') . ' ' .
                                ($course['last_name'] ?? '')
                            );
                            ?>

                            <tr>

                                <td>
                                    <span class="course-row-number">
                                        <?= $index + 1 ?>
                                    </span>
                                </td>

                                <td>

                                    <div class="course-info-cell">

                                        <div class="course-icon">
                                            <i class="fas fa-book-open"></i>
                                        </div>

                                        <div>
                                            <strong>
                                                <?= e($course['course_name']) ?>
                                            </strong>

                                            <span class="course-code">
                                                <?= e($course['course_code']) ?>
                                            </span>
                                        </div>

                                    </div>

                                </td>

                                <td>
                                    <span class="course-credit-badge">
                                        <i class="fas fa-clock"></i>
                                        <?= (int) $course['credit_hour'] ?>
                                        Credits
                                    </span>
                                </td>

                                <td>
                                    <span class="course-department">
                                        <i class="fas fa-building"></i>
                                        <?= e($course['department_name']) ?>
                                    </span>
                                </td>

                                <td>

                                    <?php if ($teacherName !== ''): ?>

                                        <span class="course-teacher">
                                            <i class="fas fa-user-tie"></i>
                                            <?= e($teacherName) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="course-unassigned">
                                            Not assigned
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <span class="course-date">
                                        <?= e(
                                            $course['created_at']
                                            ? date('M d, Y', strtotime($course['created_at']))
                                            : 'N/A'
                                        ) ?>
                                    </span>
                                </td>

                                <td>

                                    <div class="course-actions">

                                        <a href="<?= e(url('courses/edit.php?id=' . (int) $course['id'])) ?>"
                                            class="course-action-btn course-edit-btn" title="Edit course"
                                            aria-label="Edit <?= e($course['course_name']) ?>">
                                            <i class="fas fa-pen"></i>
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">

                                <div class="course-empty-state">

                                    <div class="course-empty-icon">
                                        <i class="fas fa-book-open"></i>
                                    </div>

                                    <h3>No Courses Found</h3>

                                    <p>
                                        <?= $search !== ''
                                            ? 'Try another search keyword.'
                                            : 'Start by adding your first academic course.' ?>
                                    </p>

                                    <?php if ($search === ''): ?>

                                        <a href="<?= e(url('courses/create.php')) ?>" class="course-search-btn">
                                            <i class="fas fa-plus"></i>
                                            Add Course
                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="course-table-footer">

            <span>
                Showing <?= $totalCourses ?> course(s)
            </span>

            <span>
                Student Management System
            </span>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>