<?php
declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../services/attendance_notifications.php';

requireAdminLoginApi();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Session expired. Refresh and try again.']);
    exit;
}

$studentId = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($studentId <= 0 || !in_array($action, ['present', 'pending'], true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

try {
    $pdo = getDbConnection();

    // Fetch everything the notifications need, plus the current status
    $check = $pdo->prepare(
        'SELECT id, full_name, contact, email, program, seatNo, attendance_status
         FROM students WHERE id = :id'
    );
    $check->execute(['id' => $studentId]);
    $student = $check->fetch();

    if (!$student) {
        echo json_encode(['success' => false, 'message' => 'Student not found.']);
        exit;
    }

    $wasPresent = ($student['attendance_status'] === 'present');

    if ($action === 'present') {
        $stmt = $pdo->prepare("UPDATE students
             SET attendance_status = 'present', attendance_time = NOW(), marked_by = :marked_by
             WHERE id = :id");
        $stmt->execute(['id' => $studentId, 'marked_by' => 'admin:' . $_SESSION['admin_username']]);
    } else {
        $stmt = $pdo->prepare("UPDATE students
             SET attendance_status = 'pending', attendance_time = NULL, marked_by = NULL
             WHERE id = :id");
        $stmt->execute(['id' => $studentId]);
    }

    $fetch = $pdo->prepare('SELECT id, registration_number, full_name, attendance_status, attendance_time, marked_by
         FROM students WHERE id = :id');
    $fetch->execute(['id' => $studentId]);
    $updated = $fetch->fetch();

    // Notify only on a real pending -> present transition
    if ($action === 'present' && !$wasPresent) {
        queueAttendanceNotifications($pdo, $student, $updated['attendance_time']);
    }

    echo json_encode(['success' => true, 'student' => $updated]);
} catch (Throwable $e) {
    error_log('toggle_attendance error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Something went wrong.']);
}