<?php
require_once dirname(__DIR__, 2) . '/config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$message = [];


if (!isset($_SESSION['otp_user_id'])) {
    header("Location: /grocery_store/index.php?page=login");
    exit;
}
$user_id = $_SESSION['otp_user_id'];

if (isset($_POST['verify'])) {

    $enteredOtp = $_POST['otp'];

 
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $message[] = "Invalid request.";
    } else {

    
        if (strtotime($user['otp_expires']) < time()) {
            $message[] = "OTP expired. Please login again.";
        }
       
        elseif ($enteredOtp != $user['otp_code']) {
            $message[] = "Invalid OTP.";
        }
        else {
          
            $conn->prepare("
                UPDATE users 
                SET otp_code = NULL, otp_expires = NULL 
                WHERE id = ?
            ")->execute([$user_id]);

            unset($_SESSION['otp_user_id']);

        
            if ($user['user_type'] === 'admin') {
                $_SESSION['admin_id'] = $user['id'];
                header("Location: /grocery_store/index.php?page=admin");
            } else {
                $_SESSION['user_id'] = $user['id'];
                header("Location: /grocery_store/index.php?page=home");
            }
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP – FreshMart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- External Libs -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- MAIN STYLES -->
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
            max-width: 400px;
            width: 100%;
        }
    </style>
</head>
<body>

<?php if (!empty($message)): ?>
<div id="errorAlert" style="max-width: 400px; margin: 20px auto; padding: 15px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; text-align: center; transition: opacity 0.5s ease;">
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
                <h2 style="font-size: 2.2rem; font-weight: 700; color: #333;">OTP Verification</h2>
                <p style="font-size: 1.3rem; color: #666; font-weight: 400; border:none; margin-top:0;">Enter the 6-digit code sent to your email</p>
            </div>

            <form method="POST">
                <div class="form-grp">
                    <label class="form-label">Verification Code</label>
                    <input type="text" name="otp" class="form-ctrl text-center" placeholder="123456" maxlength="6" style="letter-spacing: 5px; font-size: 2rem; font-weight: 700;" required>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" name="verify" class="btn-primary" style="width: 100%; padding: 15px; font-size: 1.6rem;">
                        Verify OTP
                    </button>
                </div>

                <div class="text-center" style="margin-top: 20px; font-size: 1.4rem; color: #666;">
                    Didn't receive the code? <a href="/grocery_store/index.php?page=login" style="color: var(--brand-red); font-weight: 700;">Back to Login</a>
                </div>
            </form>
        </div>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
