<?php
require_once dirname(__DIR__, 2) . '/config/config.php';
session_start();

$message = [];


if (!isset($_SESSION['force_password_change'], $_SESSION['temp_user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['temp_user_id'];

if (isset($_POST['change'])) {

    $newPass = $_POST['new_password'];
    $confirmPass = $_POST['confirm_password'];

    if ($newPass !== $confirmPass) {
        $message[] = "Passwords do not match.";
    } else {

        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        
        if (password_verify($newPass, $user['password'])) {
            $message[] = "New password cannot be same as old password.";
        } else {

         
            $stmt = $conn->prepare("
                SELECT password_hash 
                FROM password_history 
                WHERE user_id = ?
            ");
            $stmt->execute([$user_id]);

            foreach ($stmt as $old) {
                if (password_verify($newPass, $old['password_hash'])) {
                    $message[] = "You cannot reuse old passwords.";
                    break;
                }
            }

            if (empty($message)) {

           
                $conn->prepare("
                    INSERT INTO password_history (user_id, password_hash)
                    VALUES (?, ?)
                ")->execute([$user_id, $user['password']]);

            
                $newHash = password_hash($newPass, PASSWORD_DEFAULT);

                $conn->prepare("
                    UPDATE users 
                    SET password = ?, password_changed_at = NOW()
                    WHERE id = ?
                ")->execute([$newHash, $user_id]);

            
                unset($_SESSION['force_password_change'], $_SESSION['temp_user_id']);

                $message[] = "Password changed successfully. Please login again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <link rel="stylesheet" href="/grocery_store/public/css/components.css">
</head>
<body>

<?php
foreach ($message as $msg) {
    echo '<div class="message"><span>'.$msg.'</span></div>';
}
?>

<section class="form-container">
    <form method="POST">
        <h3>Change Password</h3>
        <input type="password" name="new_password" class="box" placeholder="New Password" required>
        <input type="password" name="confirm_password" class="box" placeholder="Confirm Password" required>
        <input type="submit" name="change" value="Change Password" class="btn">
    </form>
</section>

</body>
</html>
