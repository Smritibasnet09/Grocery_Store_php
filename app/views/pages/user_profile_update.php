<?php
// Load config (session + DB)
require_once dirname(__DIR__, 2) . '/config/config.php';

// Protect page (auth check)
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: /grocery_store/index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];
$message = [];

// ================== UPDATE PROFILE & PASSWORD (Unified) ==================
if (isset($_POST['update_account'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    // Update basic info
    $update = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
    $update->execute([$name, $email, $user_id]);
    $message[] = 'Profile info updated!';

    // Update password if fields are filled
    if (!empty($_POST['old_pass']) && !empty($_POST['new_pass'])) {
        $old_pass = md5($_POST['old_pass']);
        $new_pass = md5($_POST['new_pass']);
        $confirm_pass = md5($_POST['confirm_pass']);
        
        $check = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $check->execute([$user_id]);
        $fetch = $check->fetch(PDO::FETCH_ASSOC);
        
        if ($old_pass != $fetch['password']) {
            $message[] = 'Old password incorrect!';
        } elseif ($new_pass != $confirm_pass) {
            $message[] = 'Confirm password mismatch!';
        } else {
            $update_pw = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update_pw->execute([$new_pass, $user_id]);
            $message[] = 'Password updated successfully!';
        }
    }
}

// Fetch user data
$select_profile = $conn->prepare("SELECT * FROM users WHERE id = ?");
$select_profile->execute([$user_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings - FreshMart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/grocery_store/public/css/style.css?v=<?php echo time(); ?>">
    
    <style>
        .settings-page {
            min-height: 80vh;
            padding: 60px 20px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .compact-settings-card {
            background: white;
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.06);
            overflow: hidden;
            border: 1px solid #f0f0f0;
        }

        .settings-top {
            background: var(--brand-red);
            padding: 25px;
            text-align: center;
            color: white;
            position: relative;
        }

        .settings-top h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .btn-back-link {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: white;
            font-size: 1.8rem;
            transition: 0.3s;
        }
        .btn-back-link:hover { opacity: 0.8; }

        .settings-content {
            padding: 30px;
        }

        .form-section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d2d2d;
            margin: 25px 0 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 2px solid #f9f9f9;
            padding-bottom: 8px;
        }

        .form-section-title:first-child {
            margin-top: 0;
        }

        .form-grp {
            margin-bottom: 15px;
        }

        .form-grp label {
            font-size: 1.3rem;
            font-weight: 600;
            color: #666;
            display: block;
            margin-bottom: 6px;
        }

        .form-grp input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #eee;
            border-radius: 10px;
            font-size: 1.4rem;
            outline: none;
            transition: 0.3s;
            background: #fafafa;
        }

        .form-grp input:focus {
            border-color: var(--brand-red);
            background: #white;
            box-shadow: 0 0 0 4px rgba(160, 18, 57, 0.05);
        }

        .btn-save-settings {
            width: 100%;
            background: var(--brand-red);
            color: white;
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.5rem;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.3s;
            border: none;
            margin-top: 25px;
            box-shadow: 0 5px 15px rgba(160, 18, 57, 0.2);
        }

        .btn-save-settings:hover {
            background: #800e2d;
            transform: translateY(-2px);
        }

        .notif-box {
            padding: 12px 15px;
            background: #d4edda;
            color: #155724;
            border-radius: 10px;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        @media (max-width: 480px) {
            .settings-content { padding: 20px; }
        }
    </style>
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="settings-page">
    <div class="compact-settings-card">
        <div class="settings-top">
            <a href="index.php?page=profile" class="btn-back-link"><i class="fas fa-arrow-left"></i></a>
            <h1>Account Settings</h1>
        </div>

        <div class="settings-content">
            <?php foreach($message as $msg): ?>
                <div class="notif-box">
                    <span><?= $msg ?></span>
                    <i class="fas fa-times" style="cursor:pointer" onclick="this.parentElement.remove()"></i>
                </div>
            <?php endforeach; ?>

            <form method="POST">
                <!-- Profile Section -->
                <div class="form-section-title"><i class="fas fa-id-card"></i> Basic Information</div>
                <div class="form-grp">
                    <label>Full Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($fetch_profile['name']) ?>" required>
                </div>
                <div class="form-grp">
                    <label>Email Address</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($fetch_profile['email']) ?>" required>
                </div>

                <!-- Security Section -->
                <div class="form-section-title" style="margin-top:30px;"><i class="fas fa-shield-alt"></i> Security</div>
                <div class="form-grp">
                    <label>Current Password</label>
                    <input type="password" name="old_pass" placeholder="Confirm current to change">
                </div>
                <div class="form-grp">
                    <label>New Password</label>
                    <input type="password" name="new_pass" placeholder="New password">
                </div>
                <div class="form-grp">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_pass" placeholder="Re-type new password">
                </div>

                <button type="submit" name="update_account" class="btn-save-settings">Save Changes</button>
            </form>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<script src="/grocery_store/public/js/script.js"></script>
</body>
</html>

