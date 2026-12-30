<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

$page_title = 'Student Details';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid student ID.');
}

$stmt = $pdo->prepare(
    "SELECT s.*, d.department_name
     FROM students s
     LEFT JOIN departments d ON s.department_id = d.id
     WHERE s.id = :id
     LIMIT 1"
);

$stmt->execute(['id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(404);
    exit('Student not found.');
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="page-content">

    <div class="page-header">
        <div>
            <h1>Student Details</h1>
            <p>View complete student information.</p>
        </div>

        <a href="<?= e(url('students/index.php')) ?>" class="btn btn-secondary">
            Back to Students
        </a>
    </div>

    <section class="section">

        <table>
            <tbody>
                <tr>
                    <th>Student ID</th>
                    <td><?= e($student['student_id']) ?></td>
                </tr>

                <tr>
                    <th>First Name</th>
                    <td><?= e($student['first_name']) ?></td>
                </tr>

                <tr>
                    <th>Last Name</th>
                    <td><?= e($student['last_name']) ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?= e($student['email']) ?></td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td><?= e($student['phone'] ?? 'Not provided') ?></td>
                </tr>

                <tr>
                    <th>Gender</th>
                    <td><?= e($student['gender']) ?></td>
                </tr>

                <tr>
                    <th>Department</th>
                    <td><?= e($student['department_name'] ?? 'Not assigned') ?></td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td><?= e($student['status']) ?></td>
                </tr>

                <tr>
                    <th>Registered Date</th>
                    <td><?= e($student['created_at']) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="action-buttons">
            <a href="<?= e(url('students/edit.php?id=' . $student['id'])) ?>" class="btn btn-primary">
                Edit Student
            </a>
        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>