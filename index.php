<?php
// ======================= ERROR REPORTING =======================
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ======================= SESSION START =======================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ======================= PATH CONSTANTS =======================
define('BASE_PATH', realpath(__DIR__));
define('APP_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'app');
define('VIEW_PATH', APP_PATH . DIRECTORY_SEPARATOR . 'views');

// Optional: BASE_URL for URLs
define('BASE_URL', '/grocery_store');

$page = $_GET['page'] ?? 'home';

// ======================= ROUTER =======================
switch ($page) {

    // MAIN PAGES
    case 'home':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'home.php';
        break;

    case 'products':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'products.php';
        break;

    case 'category':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'category.php';
        break;

    case 'view':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'view_page.php';
        break;

    case 'search':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'search_page.php';
        break;

    // SHOP FLOW
    case 'cart':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'cart.php';
        break;

    case 'checkout':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'checkout.php';
        break;

    case 'wishlist':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'wishlist.php';
        break;

    // USER
    case 'profile':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'profile.php';
        break;

    case 'orders':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'orders.php';
        break;

    case 'user_profile_update':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'user_profile_update.php';
        break;

    // INFO
    case 'about':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'about.php';
        break;

    case 'contact':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'contact.php';
        break;

    // AUTH
    case 'login':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'auth' . DIRECTORY_SEPARATOR . 'login.php';
        break;

    case 'register':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'auth' . DIRECTORY_SEPARATOR . 'register.php';
        break;

    case 'verify_otp':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'auth' . DIRECTORY_SEPARATOR . 'verify_otp.php';
        break;

    // ADMIN
    case 'admin':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'admin_page.php';
        break;

    case 'admin_products':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'admin_products.php';
        break;

    case 'admin_orders':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'admin_orders.php';
        break;

    case 'admin_users':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'admin_users.php';
        break;

    case 'admin_contacts':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'admin_contacts.php';
        break;

    case 'admin_update_product':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'admin_update_product.php';
        break;

    case 'admin_update_profile':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'admin_update_profile.php';
        break;

    case 'admin_login':
        require VIEW_PATH . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'admin_login.php';
        break;

    case 'logout':
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;

    // 404 PAGE
    default:
        http_response_code(404);
        echo "<h2 style='text-align:center; margin-top:50px;'>404 - Page Not Found</h2>";
        echo '<p style="text-align:center;"><a href="' . BASE_URL . '/index.php?page=home">Go Home</a></p>';
        break;
}
