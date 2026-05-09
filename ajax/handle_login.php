<?php
    require '../includes/autoload.php';
    require '../send_email.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $mat_no = trim($_POST['mat_no']);
        $password = trim($_POST['password']);

        $result = mysqli_query($conn, "SELECT * FROM students WHERE mat_no = '$mat_no'");

        if (mysqli_num_rows($result) === 1) {
            $student = mysqli_fetch_assoc($result);

            $has_changed = (int)$student['has_changed_password'];
            $is_verified = (int)$student['is_verified'];
            $student_id = (int)$student['student_id'];

            // Check password based on whether the student has changed it
            $password_match = false;
            if ($has_changed === 1) {
                // Use password_verify for secure login
                $password_match = password_verify($password, $student['password']);
            } else {
                // Allow login if password matches matric number
                $password_match = ($password === $student['mat_no']);
            } 

            if ($password_match) {
                $_SESSION['student_id'] = $student['student_id'];
                $_SESSION['id'] = $student['id'];
                $_SESSION['surname'] = $student['surname'];
                $_SESSION['othername'] = $student['othername'];
                $_SESSION['mat_no'] = $student['mat_no'];

                if ($is_verified === 0) {
                    $code = generateUniqueCode($conn);
                    $fullname = $student["surname"]. " ".$student["othername"];

                    if (sendVerificationEmail($student['email'], $fullname, $code)) {
                        date_default_timezone_set('Africa/Lagos');
                        $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

                        mysqli_query($conn, "UPDATE students SET verification_code = '$code', code_expiry = '$expiry' WHERE student_id = $student_id");

                        echo json_encode(['status' => 'verify', 'message' => 'Verification code sent to your email.']);
                        exit();
                    } else {
                        echo json_encode(['status' => 'error', 'message' => 'Unable to send verification email. Please try again.']);
                        exit();
                    }
                } else {
                    $_SESSION['is_verified'] = 1;

                    // Force password change if not changed yet
                    if ($has_changed === 0) {
                        echo json_encode(['status' => 'change_password', 'message' => 'Please change your password to continue.']);
                        exit();
                    }

                    echo json_encode(['status' => 'success', 'message' => 'Login successful!']);
                    exit();
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Incorrect matric number or password!']);
                exit();
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Incorrect matric number or password!']);
            exit();
        }
    }

?>