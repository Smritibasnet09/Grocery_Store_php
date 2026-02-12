<?php
// Load config (session + DB)
require_once dirname(__DIR__, 2) . '/config/config.php';

// Protect page (auth check)
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: /grocery_store/index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];

// Use current ID for stats
$current_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];

// Fetch user data (Logic matched from header for consistency)
if (isset($_SESSION['user_id'])) {
    $select_profile = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $select_profile->execute([$_SESSION['user_id']]);
} else {
    $select_profile = $conn->prepare("SELECT * FROM admin WHERE id = ?");
    $select_profile->execute([$_SESSION['admin_id']]);
}
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

if(!$fetch_profile) {
    header('Location: index.php?page=logout');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - FreshMart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/grocery_store/public/css/style.css?v=<?php echo time(); ?>">
    
    <style>
        .profile-page {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: #f8f9fa;
        }

        .compact-profile-card {
            background: white;
            width: 100%;
            max-width: 450px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            overflow: hidden;
            border: 1px solid #f0f0f0;
            text-align: center;
        }

        .card-top {
            background: var(--brand-red);
            padding: 30px 20px 60px;
            position: relative;
        }

        .card-top h1 {
            color: white;
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .avatar-wrap {
            width: 110px;
            height: 110px;
            background: white;
            border-radius: 50%;
            margin: -55px auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 4px solid white;
        }

        .avatar-wrap i {
            font-size: 5rem;
            color: var(--brand-red);
        }

        .user-details {
            padding: 0 30px 40px;
        }

        .user-name {
            font-size: 2.4rem;
            font-weight: 800;
            color: #2d2d2d;
            margin-bottom: 5px;
        }

        .user-email {
            font-size: 1.5rem;
            color: #777;
            margin-bottom: 25px;
        }

        .compact-stats {
            display: flex;
            background: #fbfbfb;
            border: 1px solid #f0f0f0;
            border-radius: 16px;
            margin-bottom: 30px;
        }

        .stat-item {
            flex: 1;
            padding: 15px;
            border-right: 1px solid #f0f0f0;
        }

        .stat-item:last-child {
            border-right: none;
        }

        .stat-val {
            display: block;
            font-size: 2rem;
            font-weight: 800;
            color: #2d2d2d;
        }

        .stat-lbl {
            font-size: 1.1rem;
            color: #999;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .profile-btn-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .p-btn {
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.4rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
        }

        .p-btn.primary {
            background: var(--brand-red);
            color: white;
        }

        .p-btn.primary:hover {
            background: #800e2d;
            transform: translateY(-2px);
            color: white;
        }

        .p-btn.secondary {
            background: #f5f5f5;
            color: #555;
        }

        .p-btn.secondary:hover {
            background: #ebebeb;
            color: #e74c3c;
        }
    </style>
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="profile-page">
    <div class="compact-profile-card">
        <div class="card-top">
            <h1>My Profile</h1>
        </div>
        
        <div class="avatar-wrap">
            <i class="fas fa-user-circle"></i>
        </div>

        <div class="user-details">
            <div class="user-name"><?= htmlspecialchars($fetch_profile['name']) ?></div>
            <div class="user-email"><?= htmlspecialchars($fetch_profile['email']) ?></div>

            <div class="compact-stats">
                <?php
                $cnt_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
                $cnt_cart->execute([$user_id]);
                $cnt_wish = $conn->prepare("SELECT * FROM wishlist WHERE user_id = ?");
                $cnt_wish->execute([$user_id]);
                ?>
                <div class="stat-item">
                    <span class="stat-val"><?= $cnt_cart->rowCount() ?></span>
                    <span class="stat-lbl">Cart</span>
                </div>
                <div class="stat-item">
                    <span class="stat-val"><?= $cnt_wish->rowCount() ?></span>
                    <span class="stat-lbl">Wishlist</span>
                </div>
            </div>

            <div class="profile-btn-group">
                <a href="index.php?page=user_profile_update" class="p-btn secondary">
                    <i class="fas fa-cog"></i> Account Settings
                </a>
                <a href="index.php?page=contact" class="p-btn primary">
                    <i class="fas fa-headset"></i> Contact Us
                </a>
                <a href="index.php?page=logout" class="p-btn secondary">
                    <i class="fas fa-sign-out-alt"></i> Sign Out
                </a>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<script src="/grocery_store/public/js/script.js"></script>
</body>
</html>

