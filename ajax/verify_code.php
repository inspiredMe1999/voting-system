<?php
    include '../includes/autoload.php';
    include '../send_email.php';

    header('Content-Type: application/json');

    $student_id = $_SESSION['student_id'] ?? null;

    if (!$student_id) {
        echo json_encode(['status' => 'error', 'message' => 'Session expired. Please log in again.']);
        exit;
    }

    $student_id = intval($student_id);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'verify') {
            $input_code = mysqli_real_escape_string($conn, trim($_POST['code'] ?? ''));

            $result = mysqli_query($conn, "SELECT * FROM students WHERE student_id = $student_id");
            if (!$result || !mysqli_num_rows($result)) {
                echo json_encode(['status' => 'error', 'message' => 'Student not found']);
                exit;
            }

            $row = mysqli_fetch_assoc($result);
            
            if ($row['verification_code'] === $input_code && strtotime($row['code_expiry']) > time()) {
                $update = mysqli_query($conn, "UPDATE students SET is_verified = 1, verification_code = NULL, code_expiry = NULL WHERE student_id = $student_id");
                if ($update) {
                    $_SESSION['is_verified'] = 1;
                    echo json_encode(['status' => 'success', 'message' => 'Verification complete']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to update verification status']);
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Invalid or expired code']);
            }
            exit;
        }

        if ($action === 'resend') {
            $code = generateUniqueCode($conn);
            
            $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
            $update = mysqli_query($conn, "UPDATE students SET verification_code = '$code', code_expiry = '$expiry' WHERE student_id = $student_id");

            if (!$update) {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update verification code']);
                exit;
            }

            $email_result = mysqli_query($conn, "SELECT email, surname, othername FROM students WHERE student_id = $student_id");
            $email_data = mysqli_fetch_assoc($email_result);
            $email = $email_data['email'] ?? '';
            $fullname = $email_data["surname"]. " " .$email_data["othername"];

            if (!$email) {
                echo json_encode(['status' => 'error', 'message' => 'Email not found']);
                exit;
            }

            if (sendVerificationEmail($email, $fullname, $code)) {
                echo json_encode(['status' => 'success', 'message' => 'A new code was sent to your email']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to send email']);
            }
            exit;
        }

        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        exit;
    }
