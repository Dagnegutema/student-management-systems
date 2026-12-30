-- ==========================================
-- STUDENT MANAGEMENT SYSTEM
-- INITIAL SAMPLE DATA
-- ==========================================

USE `student management system`;

-- ==========================================
-- 1. DEPARTMENTS
-- ==========================================

INSERT INTO departments (
    department_name,
    description,
    status
)
VALUES
(
    'Software Engineering',
    'Software Engineering Department',
    'active'
),
(
    'Computer Science',
    'Computer Science Department',
    'active'
),
(
    'Information Technology',
    'Information Technology Department',
    'active'
);

-- ==========================================
-- 2. SAMPLE TEACHERS
-- ==========================================

INSERT INTO teachers (
    first_name,
    last_name,
    email,
    phone,
    department_id
)
VALUES
(
    'Abebe',
    'Kebede',
    'abebe@example.com',
    '0911000001',
    (
        SELECT id
        FROM departments
        WHERE department_name = 'Software Engineering'
    )
),
(
    'Mekdes',
    'Tesfaye',
    'mekdes@example.com',
    '0911000002',
    (
        SELECT id
        FROM departments
        WHERE department_name = 'Computer Science'
    )
);
-- ==========================================
-- 3. SAMPLE COURSES
-- ==========================================

INSERT INTO courses (
    course_code,
    course_name,
    credit_hour,
    department_id,
    teacher_id
)
VALUES
(
    'SE101',
    'Introduction to Software Engineering',
    3,
    (
        SELECT id
        FROM departments
        WHERE department_name = 'Software Engineering'
    ),
    (
        SELECT id
        FROM teachers
        WHERE email = 'abebe@example.com'
    )
),
(
    'CS101',
    'Introduction to Computer Science',
    3,
    (
        SELECT id
        FROM departments
        WHERE department_name = 'Computer Science'
    ),
    (
        SELECT id
        FROM teachers
        WHERE email = 'mekdes@example.com'
    )
);

-- ==========================================
-- 4. SAMPLE STUDENTS
-- ==========================================

INSERT INTO students (
    student_id,
    first_name,
    last_name,
    email,
    phone,
    gender,
    department_id,
    status
)
VALUES
(
    'STU001',
    'Dawit',
    'Abebe',
    'dawit@example.com',
    '0911000011',
    'Male',
    (
        SELECT id
        FROM departments
        WHERE department_name = 'Software Engineering'
    ),
    'active'
),
(
    'STU002',
    'Hana',
    'Bekele',
    'hana@example.com',
    '0911000012',
    'Female',
    (
        SELECT id
        FROM departments
        WHERE department_name = 'Computer Science'
    ),
    'active'
);

-- ==========================================
-- 5. SAMPLE ENROLLMENTS
-- ==========================================

INSERT INTO enrollments (
    student_id,
    course_id,
    enrollment_date,
    status
)
VALUES
(
    (
        SELECT id
        FROM students
        WHERE student_id = 'STU001'
    ),
    (
        SELECT id
        FROM courses
        WHERE course_code = 'SE101'
    ),
    CURRENT_DATE,
    'enrolled'
),
(
    (
        SELECT id
        FROM students
        WHERE student_id = 'STU002'
    ),
    (
        SELECT id
        FROM courses
        WHERE course_code = 'CS101'
    ),
    CURRENT_DATE,
    'enrolled'
);