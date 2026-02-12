<?php
// ================= CONFIG =================
require_once dirname(__DIR__, 2) . '/config/config.php';

// ================= AUTH CHECK =================
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: /grocery_store/index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];

// ================= HANDLE MESSAGE FORM =================
if (isset($_POST['send'])) {

    $name   = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $email  = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $number = filter_var($_POST['number'], FILTER_SANITIZE_SPECIAL_CHARS);
    $msg    = filter_var($_POST['msg'], FILTER_SANITIZE_SPECIAL_CHARS);

    $select_message = $conn->prepare(
        "SELECT * FROM message WHERE name = ? AND email = ? AND number = ? AND message = ?"
    );
    $select_message->execute([$name, $email, $number, $msg]);

    if ($select_message->rowCount() > 0) {
        $message[] = 'Message already sent!';
    } else {
        $insert_message = $conn->prepare(
            "INSERT INTO message (user_id, name, email, number, message) VALUES (?, ?, ?, ?, ?)"
        );
        $insert_message->execute([$user_id, $name, $email, $number, $msg]);
        $message[] = 'Message sent successfully!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/grocery_store/public/css/style.css?v=<?php echo time(); ?>">
    
    <style>
        .contact-section {
            max-width: 500px;
            margin: 0 auto;
            padding: 50px 20px;
            font-family: 'Poppins', sans-serif;
        }

        .contact-title {
            font-family: 'Poppins', sans-serif;
            font-size: 2.8rem;
            font-weight: 700;
            color: #2d2d2d;
            text-align: center;
            margin-bottom: 10px;
        }

        .contact-subtitle {
            font-family: 'Poppins', sans-serif;
            font-size: 1.3rem;
            color: #888;
            text-align: center;
            margin-bottom: 35px;
            font-weight: 400;
            line-height: 1.6;
        }

        .contact-form {
            background: white;
            padding: 0;
        }

        .contact-form .box {
            width: 100%;
            padding: 14px 16px;
            font-family: 'Poppins', sans-serif;
            font-size: 1.4rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            outline: none;
            transition: all 0.2s ease;
            background: white;
            margin-bottom: 15px;
            color: #333;
        }

        .contact-form .box::placeholder {
            color: #999;
            font-weight: 400;
        }

        .contact-form .box:focus {
            border-color: #A01239;
        }

        .contact-form textarea.box {
            resize: vertical;
            min-height: 100px;
            font-family: 'Poppins', sans-serif;
        }

        .contact-form .btn {
            width: 100%;
            padding: 15px;
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: #A01239;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 5px;
        }

        .contact-form .btn:hover {
            background: #7f0e2d;
        }

        .message {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'Poppins', sans-serif;
            font-size: 1.4rem;
        }

        .message i {
            cursor: pointer;
            font-size: 1.6rem;
            color: #155724;
        }

        .message i:hover {
            color: #0c3d1a;
        }
    </style>
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<!-- ================= CONTACT SECTION ================= -->
<section class="contact-section">

    <h1 class="contact-title">Contact Us</h1>
    <p class="contact-subtitle">Need to get in touch with us? Either fill out the form with your inquiry or find the department email you'd like to contact below.</p>

    <?php
    if (isset($message)) {
        foreach ($message as $msg) {
            echo '<div class="message"><span>' . htmlspecialchars($msg) . '</span>
                  <i class="fas fa-times" onclick="this.parentElement.remove();"></i></div>';
        }
    }
    ?>

    <form action="" method="POST" class="contact-form">
        <input type="text" name="name" class="box" required placeholder="First Name">
        <input type="email" name="email" class="box" required placeholder="Email Address">
        <input type="text" name="number" class="box" required placeholder="Phone Number">
        <textarea name="msg" class="box" required placeholder="What can we help you with?"></textarea>
        <input type="submit" value="Submit" class="btn" name="send">
    </form>

</section>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<!-- Custom JS -->
<script src="/grocery_store/public/js/script.js"></script>

</body>
</html>
