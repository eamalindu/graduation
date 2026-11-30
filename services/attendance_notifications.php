<?php
declare(strict_types=1);

require_once __DIR__ . '/phone.php';
require_once __DIR__ . '/Notifier.php';

/**
 * Queue the SMS + email for a student whose attendance was just recorded.
 * Never throws: a queue failure must not break the attendance response.
 *
 * $student needs: id, full_name, contact, email, program, seatNo
 */
function queueAttendanceNotifications(PDO $pdo, array $student, ?string $attendanceTime): void
{
    try {
        $q = $pdo->prepare(
            'INSERT IGNORE INTO notification_queue (student_id, channel, recipient, subject, body)
             VALUES (:sid, :ch, :rcpt, :subj, :body)'
        );

        // SMS (plain text, local mobiles only)
        $seat    = trim((string)($student['seatNo'] ?? ''));
        $smsText = "Hi {$student['full_name']},\n\nYour graduation attendance was recorded at {$attendanceTime}.\n\n"
            . ($seat !== '' ? "Seat number: {$seat}\n\n" : '')
            . "Your seat allocation details have been sent to your email.\n\nThe email includes the assigned seat numbers for both you and your guest.\n\nPlease check your inbox for details.\n\n"
            . "- Graduation Team";

        $sms = lkMobile($student['contact'] ?? null);
        if ($sms !== null) {
            $q->execute([
                'sid'  => $student['id'],
                'ch'   => 'sms',
                'rcpt' => $sms,
                'subj' => null,
                'body' => $smsText,
            ]);
        }

        // Email (HTML template)
        if (filter_var($student['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            $html = Notifier::renderTemplate('graduation_email.html', [
                'name'          => $student['full_name'],
                'programme'     => $student['program'] ?? '-',
                'seat_no'       => $student['seatNo'] ?? '-',
                'registered_on' => !empty($attendanceTime)
                    ? date('Y-m-d, h:i A', strtotime($attendanceTime))
                    : '-',
            ]);

            $q->execute([
                'sid'  => $student['id'],
                'ch'   => 'email',
                'rcpt' => $student['email'],
                'subj' => 'Graduation Ceremony 2026 - Registration Confirmed',
                'body' => $html,
            ]);
        }
    } catch (Throwable $e) {
        error_log('queue error: ' . $e->getMessage());
    }
}