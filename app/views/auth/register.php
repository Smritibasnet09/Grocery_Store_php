<?php

require_once dirname(__DIR__, 2) . '/config/config.php';


require_once dirname(__DIR__, 2) . '/phpmailer/Exception.php';
require_once dirname(__DIR__, 2) . '/phpmailer/PHPMailer.php';
require_once dirname(__DIR__, 2) . '/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = [];

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['pass'];
    $cpassword = $_POST['cpass'];

    if ($password !== $cpassword) {
        $message[] = 'Confirm password does not match!';
    } else {

        try {
            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);

            if ($check->rowCount() > 0) {
                $message[] = 'User email already exists!';
            } else {

                $image = $_FILES['image']['name'] ?? '';
                $tmp = $_FILES['image']['tmp_name'] ?? '';
                
               
                $folder = dirname(__DIR__, 3) . '/uploaded_img/' . $image;
                
                
                if (!is_dir(dirname($folder))) {
                    mkdir(dirname($folder), 0777, true);
                }

                $hashed = password_hash($password, PASSWORD_DEFAULT);

               
                $otp = rand(100000, 999999);

                $insert = $conn->prepare("
                    INSERT INTO users (name, email, password, image, login_attempts, password_changed_at, otp_code, otp_expires)
                    VALUES (?, ?, ?, ?, 0, NOW(), ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE))
                ");
                $insert->execute([$name, $email, $hashed, $image, $otp]);
                
                $newUserId = $conn->lastInsertId();

                if (!empty($tmp)) {
                    move_uploaded_file($tmp, $folder);
                }
                
          
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->SMTPDebug = 0;
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'smriti_25123846@sunway.edu.np';     
                    $mail->Password = 'zvvxuiksoitefzid';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    
                    $mail->SMTPOptions = array(
                        'ssl' => array(
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true
                        )
                    );

                    $mail->setFrom('smriti_25123846@sunway.edu.np', 'FreshMart Grocery');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
                    $mail->Subject = 'Verify Your FreshMart Account';
                    $mail->Body = "
                        <h2>Welcome to FreshMart!</h2>
                        <h3>Your OTP is: <b>$otp</b></h3>
                        <p>This OTP is valid for 5 minutes.</p>
                    ";

                    $mail->send();
                } catch (Exception $e) {
                    $message[] = 'Email could not be sent: ' . $mail->ErrorInfo;
                }
                
              
                $_SESSION['otp_user_id'] = $newUserId;

                header('Location: /grocery_store/index.php?page=verify_otp');
                exit;
            }
        } catch (PDOException $e) {
            $message[] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join FreshMart – Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
 
    <link rel="stylesheet" href="/grocery_store/public/css/style.css">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .auth-wrapper {
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .auth-card {
            max-width: 500px;
            width: 100%;
        }
    </style>
</head>
<body>

<?php if (!empty($message)): ?>
<div id="errorAlert" style="max-width: 500px; margin: 20px auto; padding: 15px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; text-align: center; transition: opacity 0.5s ease;">
    <?php foreach ($message as $msg): ?>
        <div style="font-size: 1.4rem; color: #856404; margin-bottom: 5px;">
            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($msg) ?>
        </div>
    <?php endforeach; ?>
</div>
<script>
    setTimeout(function() {
        var alert = document.getElementById('errorAlert');
        if (alert) {
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        }
    }, 5000);
</script>
<?php endif; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="c-card">
            <div class="h-title text-center">
                <div class="brand-logo mb-2" style="color: var(--brand-red); font-size: 3rem; font-weight: 800; display: flex; align-items: center; justify-content: center; gap: 10px;">
                    <i class="fas fa-shopping-basket" style="font-size: 3.5rem;"></i> FreshMart
                </div>
                <h2 style="font-size: 2.2rem; font-weight: 700; color: #333;">Create Account</h2>
                <p style="font-size: 1.3rem; color: #666; font-weight: 400; border:none; margin-top:0;">Join our community for fresh groceries</p>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-grp">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-ctrl" placeholder="Enter name" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-grp">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-ctrl" placeholder="email@gmail.com" required>
                        </div>
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-grp">
                            <label class="form-label">Password</label>
                            <input type="password" name="pass" class="form-ctrl" placeholder="Create password" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-grp">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="cpass" class="form-ctrl" placeholder="Verify password" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-grp">
                    <label class="form-label">Profile Picture</label>
                    <input type="file" name="image" class="form-ctrl" accept="image/jpg, image/jpeg, image/png" required>
                </div>

                <div style="margin-top: 25px;">
                    <button type="submit" name="submit" class="btn-primary" style="width: 100%; padding: 14px; font-size: 1.6rem; border-radius:10px;">
                        Register Now
                    </button>
                </div>

                <div class="text-center" style="margin-top: 20px; font-size: 1.4rem; color: #666;">
                    Already have an account? <a href="/grocery_store/index.php?page=login" style="color: var(--brand-red); font-weight: 700;">Login here</a>
                </div>
            </form>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
