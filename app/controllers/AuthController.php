<?php


require_once __DIR__ . '/../phpmailer/Exception.php';
require_once __DIR__ . '/../phpmailer/PHPMailer.php';
require_once __DIR__ . '/../phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


class AuthController
{
  
    public function handle($page)
    {
        $file = __DIR__ . "/../views/auth/{$page}.php";

        if (file_exists($file)) {
            require $file;
        } else {
            http_response_code(404);
            echo "404 Page not found (Auth)";
        }
    }

    
    public function sendOtpEmail($email, $otp)
    {
        $mail = new PHPMailer(true);

        try {
            // SMTP settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'smriti_25123846@sunway.edu.np';      
            $mail->Password   = 'zvvxuiksoitefzid';       
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Email content
            $mail->setFrom('yourgmail@gmail.com', 'Grocery Store');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'OTP Verification Code';
            $mail->Body    = "
                <h2>OTP Verification</h2>
                <p>Your OTP code is:</p>
                <h1>{$otp}</h1>
                <p>This OTP is valid for 5 minutes.</p>
            ";

            $mail->send();
            return true;

        } catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
    exit;
}

        }
    }

