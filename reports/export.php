<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$sql = "
    SELECT
        a.attendance_date,
        s.student_code,
        s.first_name,
        s.last_name,
        c.course_code,
        c.course_name,
        a.status,
        a.remarks
    FROM attendance a
    INNER JOIN students s ON s.id = a.student_id
    INNER JOIN courses c ON c.id = a.course_id
    ORDER BY a.attendance_date DESC
";

$stmt = $pdo->query($sql);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="attendance_report.csv"');

$output = fopen('php://output', 'w');

// Excel UTF-8 support
fwrite($output, "\xEF\xBB\xBF");

fputcsv($output, [
    'Attendance Date',
    'Student Code',
    'First Name',
    'Last Name',
    'Course Code',
    'Course Name',
    'Status',
    'Remarks'
]);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['attendance_date'],
        $row['student_code'],
        $row['first_name'],
        $row['last_name'],
        $row['course_code'],
        $row['course_name'],
        $row['status'],
        $row['remarks']
    ]);
}

fclose($output);
exit;
