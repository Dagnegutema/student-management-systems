<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$page_title = 'Add Student';
$error = '';

$departments = $pdo->query(
    "SELECT id, department_name
     FROM departments
     WHERE status = 'active'
     ORDER BY department_name"
)->fetchAll();

if (is_post()) {

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid request. Please refresh the page.';
    } else {

        $student_id = trim($_POST['student_id'] ?? '');
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $gender = $_POST['gender'] ?? '';
        $department_id = $_POST['department_id'] ?? '';

        if (
            $student_id === '' ||
            $first_name === '' ||
            $last_name === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !in_array($gender, ['Male', 'Female', 'Other'], true)
        ) {
            $error = 'Please enter valid information in all required fields.';
        } else {

            try {

                $stmt = $pdo->prepare(
                    "INSERT INTO students
                    (
                        student_id,
                        first_name,
                        last_name,
                        email,
                        phone,
                        gender,
                        department_id
                    )
                    VALUES
                    (
                        :student_id,
                        :first_name,
                        :last_name,
                        :email,
                        :phone,
                        :gender,
                        :department_id
                    )"
                );

                $stmt->execute([
                    'student_id' => $student_id,
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'email' => $email,
                    'phone' => $phone !== '' ? $phone : null,
                    'gender' => $gender,
                    'department_id' => $department_id !== ''
                        ? (int) $department_id
                        : null
                ]);

                set_flash('success', 'Student added successfully.');

                redirect('students/index.php');

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $error = 'Could not add student. Check whether the Student ID or email already exists.';
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="page-content">

    <div class="page-header">
        <div>
            <h1>Add New Student</h1>
            <p>Enter the student's information below.</p>
        </div>
    </div>

    <section class="section">

        <?php if ($error !== ''): ?>
            <div class="alert alert-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>
<form method="POST"
      action="<?= e(url('students/store.php')) ?>"
      data-validate>
            <div class="form-group">
                <label for="student_id">Student ID *</label>
                <input type="text" id="student_id" name="student_id" class="form-control" required
                    value="<?= e($_POST['student_id'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" name="first_name" class="form-control" required
                    value="<?= e($_POST['first_name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="last_name">Last Name *</label>
                <input type="text" id="last_name" name="last_name" class="form-control" required
                    value="<?= e($_POST['last_name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" required
                    value="<?= e($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="gender">Gender *</label>
                <select id="gender" name="gender" class="form-control" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="department_id">Department</label>
                <select id="department_id" name="department_id" class="form-control">
                    <option value="">Select Department</option>

                    <?php foreach ($departments as $department): ?>
                        <option value="<?= (int) $department['id'] ?>">
                            <?= e($department['department_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Student
            </button>

            <a href="<?= e(url('students/index.php')) ?>" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>