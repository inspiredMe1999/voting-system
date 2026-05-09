<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;

    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    function sendVerificationEmail($email, $fullname, $code) {
        $mail = new PHPMailer(true);

        try {
            //$mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'clemzysammy210@gmail.com';
            $mail->Password = 'lade vlnt iwtv qjoq'; // App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // use STARTTLS
            $mail->Port = 587; // use port 587
            $mail->SMTPKeepAlive = true;
            
        //     $mail->SMTPOptions = [
        //     'ssl' => [
        //         'verify_peer' => true,
        //         'verify_peer_name' => true,
        //         'allow_self_signed' => false,
        //         'cafile' => '/sdcard/cacert.pem', // Replace with actual path
        //     ],
        // ];

            $mail->setFrom('clemzysammy210@gmail.com', 'Student Voting System ');
            $mail->addAddress($email);

            // Email content
            $mail->isHTML(true);
            $mail->Subject = 'Your Verification Code';
            $mail->Body = '
                <div style="font-family:Segoe UI,Roboto,sans-serif; background-color:#f4f6f8; padding:15px;">
                    <div style="max-width:400px; margin:0 auto; background:#fff; border-radius:8px; padding:30px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                    <h2 style="color:#007bff; margin-bottom:20px;">Email Verification</h2>
                    <p style="font-size:16px; color:#333;">Hello, <b>' . $fullname . '</b></p>
                    <p style="font-size:16px; color:#333;">Your verification code is:</p>
                    <p style="font-size:24px; font-weight:bold; color:#007bff; letter-spacing:2px; margin:20px auto;text-align:center;">' . $code . '</p>
                    <p style="font-size:14px; color:#666;">This code will expire in <strong>10 minutes</strong>. Please do not share this code with anyone.</p>
                    <hr style="margin:30px 0; border:none; border-top:1px solid #eee;">
                    <p style="font-size:13px; color:gray;">If you did not request this code, please ignore this email.</p>
                    </div>
                </div>';

            if($mail->send()){
                return true;
            } else {
                return false;
            }
            
        } catch (Exception $e) {
            return false;
        }
    }