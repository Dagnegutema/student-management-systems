<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Enrollment Management';

$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT
        e.id,
        e.enrollment_date,
        e.status,
        s.student_id,
        s.first_name,
        s.last_name,
        c.course_code,
        c.course_name
    FROM enrollments e
    INNER JOIN students s ON s.id = e.student_id
    INNER JOIN courses c ON c.id = e.course_id
";

$params = [];

if ($search !== '') {
    $sql .= "
        WHERE
            s.student_id LIKE :student_id
            OR s.first_name LIKE :first_name
            OR s.last_name LIKE :last_name
            OR c.course_code LIKE :course_code
            OR c.course_name LIKE :course_name
            OR e.status LIKE :status
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':student_id' => $keyword,
        ':first_name' => $keyword,
        ':last_name' => $keyword,
        ':course_code' => $keyword,
        ':course_name' => $keyword,
        ':status' => $keyword,
    ];
}

$sql .= " ORDER BY e.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$enrollments = $stmt->fetchAll();

$totalEnrollments = count($enrollments);
$enrolledCount = 0;
$completedCount = 0;
$droppedCount = 0;

foreach ($enrollments as $enrollment) {
    switch ($enrollment['status']) {
        case 'enrolled':
            $enrolledCount++;
            break;

        case 'completed':
            $completedCount++;
            break;

        case 'dropped':
            $droppedCount++;
            break;
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">

    <div class="enrollments-page">

        <!-- Page Hero -->
        <section class="enrollments-hero">
            <div class="enrollments-hero-content">
                <span class="enrollments-eyebrow">
                    <i class="fas fa-graduation-cap"></i>
                    ACADEMIC MANAGEMENT
                </span>

                <h1>Enrollment Management</h1>

                <p>
                    Manage student course registrations and monitor
                    enrollment progress in one place.
                </p>
            </div>

            <div class="enrollments-hero-action">
                <a href="create.php" class="enrollments-add-btn">
                    <i class="fas fa-plus"></i>
                    Enroll Student
                </a>
            </div>
        </section>

        <!-- Statistics -->
        <section class="enrollments-stats">

            <div class="enrollment-stat-card">
                <div class="enrollment-stat-icon stat-blue">
                    <i class="fas fa-clipboard-list"></i>
                </div>

                <div>
                    <span>Total Enrollments</span>
                    <h2>
                        <?= $totalEnrollments ?>
                    </h2>
                    <small>Matching records</small>
                </div>
            </div>

            <div class="enrollment-stat-card">
                <div class="enrollment-stat-icon stat-green">
                    <i class="fas fa-user-check"></i>
                </div>

                <div>
                    <span>Enrolled</span>
                    <h2>
                        <?= $enrolledCount ?>
                    </h2>
                    <small>Currently registered</small>
                </div>
            </div>

            <div class="enrollment-stat-card">
                <div class="enrollment-stat-icon stat-purple">
                    <i class="fas fa-graduation-cap"></i>
                </div>

                <div>
                    <span>Completed</span>
                    <h2>
                        <?= $completedCount ?>
                    </h2>
                    <small>Completed courses</small>
                </div>
            </div>

            <div class="enrollment-stat-card">
                <div class="enrollment-stat-icon stat-orange">
                    <i class="fas fa-user-minus"></i>
                </div>

                <div>
                    <span>Dropped</span>
                    <h2>
                        <?= $droppedCount ?>
                    </h2>
                    <small>Dropped enrollments</small>
                </div>
            </div>

        </section>

        <!-- Enrollment Table -->
        <section class="enrollments-card">

            <div class="enrollments-card-header">
                <div>
                    <h2>Enrollment Records</h2>
                    <p>View and manage registered students and courses.</p>
                </div>

                <span class="enrollment-record-count">
                    <?= $totalEnrollments ?> Records
                </span>
            </div>

            <!-- Search -->
            <form method="GET" action="index.php" class="enrollments-toolbar">

                <div class="enrollment-search-box">
                    <i class="fas fa-search"></i>

                    <input type="search" name="search" placeholder="Search student, course or status..."
                        value="<?= e($search) ?>">

                    <?php if ($search !== ''): ?>
                        <a href="index.php" class="enrollment-clear-search" title="Clear search">
                            <i class="fas fa-times"></i>
                        </a>
                    <?php endif; ?>
                </div>

                <button type="submit" class="enrollment-search-btn">
                    Search
                </button>

            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="enrollments-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Enrollment Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($enrollments)): ?>

                            <tr>
                                <td colspan="6">
                                    <div class="enrollment-empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-folder-open"></i>
                                        </div>

                                        <h3>No enrollments found</h3>

                                        <p>
                                            <?= $search !== ''
                                                ? 'Try another search keyword.'
                                                : 'Start by enrolling a student in a course.' ?>
                                        </p>

                                        <?php if ($search === ''): ?>
                                            <a href="create.php" class="enrollments-add-btn empty-add-btn">
                                                <i class="fas fa-plus"></i>
                                                Enroll Student
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($enrollments as $index => $enrollment): ?>

                                <?php
                                $status = strtolower($enrollment['status']);

                                $statusClass = match ($status) {
                                    'enrolled' => 'status-enrolled',
                                    'completed' => 'status-completed',
                                    'dropped' => 'status-dropped',
                                    default => 'status-unknown',
                                };

                                $studentName = $enrollment['first_name'] . ' ' .
                                    $enrollment['last_name'];

                                $initials = strtoupper(
                                    substr($enrollment['first_name'], 0, 1) .
                                    substr($enrollment['last_name'], 0, 1)
                                );
                                ?>

                                <tr>
                                    <td class="enrollment-number">
                                        <?= $index + 1 ?>
                                    </td>

                                    <td>
                                        <div class="enrollment-student">
                                            <div class="student-avatar">
                                                <?= e($initials) ?>
                                            </div>

                                            <div class="student-details">
                                                <strong>
                                                    <?= e($studentName) ?>
                                                </strong>
                                                <span>
                                                    ID:
                                                    <?= e($enrollment['student_id']) ?>
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="enrollment-course">
                                            <strong>
                                                <?= e($enrollment['course_name']) ?>
                                            </strong>

                                            <span>
                                                <?= e($enrollment['course_code']) ?>
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="enrollment-date">
                                            <i class="far fa-calendar-alt"></i>
                                            <?= e($enrollment['enrollment_date']) ?>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="enrollment-status <?= e($statusClass) ?>">
                                            <span class="status-dot"></span>
                                            <?= e(ucfirst($status)) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a href="edit.php?id=<?= (int) $enrollment['id'] ?>" class="enrollment-edit-btn"
                                            title="Edit enrollment">
                                            <i class="fas fa-pen"></i>
                                            Edit
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <div class="enrollments-card-footer">
                <span>
                    Showing
                    <?= $totalEnrollments ?> enrollment record(s)
                </span>

                <span>
                    <i class="fas fa-shield-alt"></i>
                    Enrollment Management System
                </span>
            </div>

        </section>

    </div>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>