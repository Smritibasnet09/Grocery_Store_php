<?php

require_once dirname(__DIR__, 2) . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = [];


if (isset($_POST['submit'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['pass'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        header("Location: /grocery_store/index.php?page=admin");
        exit;
    } else {
        $message[] = "Incorrect email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login – FreshMart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- External Libs -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- MAIN STYLES (Exact same as User Login) -->
    <link rel="stylesheet" href="/grocery_store/public/css/style.css">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .auth-wrapper {
            min-height: 100vh;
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
                <h2 style="font-size: 2.2rem; font-weight: 700; color: #333;">Admin Login</h2>
                <p style="font-size: 1.3rem; color: #666; font-weight: 400; border:none; margin-top:0;">Please login to admin account</p>
            </div>

            <?php
            if(isset($message)){
               foreach($message as $msg){
                  echo '<div style="background:#fff3cd;padding:10px;text-align:center;border-bottom:1px solid #ffeeba; font-size:1.4rem; margin-bottom:20px; border-radius:8px;">'.$msg.'</div>';
               }
            }
            ?>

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
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>