<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once dirname(__DIR__, 2) . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = [];


if (isset($_POST['submit'])) {

   
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['pass'];


    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $message[] = "Incorrect email or password!";
    } else {

     
        if ($user['lock_until'] && strtotime($user['lock_until']) > time()) {
            $message[] = "Account locked. Try again later.";
        } else {

           
            if (!password_verify($password, $user['password'])) {

                $conn->prepare("
                    UPDATE users 
                    SET login_attempts = login_attempts + 1 
                    WHERE id = ?
                ")->execute([$user['id']]);

                if ($user['login_attempts'] + 1 >= 5) {
                    $conn->prepare("
                        UPDATE users 
                        SET lock_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                        WHERE id = ?
                    ")->execute([$user['id']]);
                }

                $message[] = "Incorrect email or password!";
            } else {

             
                $conn->prepare("
                    UPDATE users 
                    SET login_attempts = 0, lock_until = NULL 
                    WHERE id = ?
                ")->execute([$user['id']]);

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
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome Back to FreshMart – Login</title>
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
            max-width: 450px;
            width: 100%;
        }
    </style>
</head>
<body>


<div class="auth-wrapper">
    <div class="auth-card">
        <div class="c-card">
            <div class="h-title text-center">
                <div class="brand-logo mb-2" style="color: var(--brand-red); font-size: 3rem; font-weight: 800; display: flex; align-items: center; justify-content: center; gap: 10px;">
                    <i class="fas fa-shopping-basket" style="font-size: 3.5rem;"></i> FreshMart
                </div>
                <h2 style="font-size: 2.2rem; font-weight: 700; color: #333;">Welcome Back</h2>
                <p style="font-size: 1.3rem; color: #666; font-weight: 400; border:none; margin-top:0;">Please login to your account</p>
            </div>

            <form method="POST">
                <div class="form-grp">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-ctrl" placeholder="name@example.com" required>
                </div>
                
                <div class="form-grp">
                    <label class="form-label">Password</label>
                    <input type="password" name="pass" class="form-ctrl" placeholder="Enter your password" required>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" name="submit" class="btn-primary" style="width: 100%; padding: 15px; font-size: 1.6rem;">
                        Login Now
                    </button>
                </div>

                <div class="text-center" style="margin-top: 20px; font-size: 1.4rem; color: #666;">
                    Don't have an account? <a href="/grocery_store/index.php?page=register" style="color: var(--brand-red); font-weight: 700;">Register here</a>
                </div>
            </form>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>