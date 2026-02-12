<?php
// Load config (session + DB)
require_once dirname(__DIR__, 2) . '/config/config.php';

// Protect page (auth check)
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: /grocery_store/index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];

// ================== ADD TO WISHLIST ==================
if (isset($_POST['add_to_wishlist'])) {

    $pid     = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);
    $p_name  = filter_var($_POST['p_name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_SPECIAL_CHARS);
    
    $check_wishlist = $conn->prepare(
        "SELECT * FROM wishlist WHERE name = ? AND user_id = ?"
    );
    $check_wishlist->execute([$p_name, $user_id]);

    $check_cart = $conn->prepare(
        "SELECT * FROM cart WHERE name = ? AND user_id = ?"
    );
    $check_cart->execute([$p_name, $user_id]);

    if ($check_wishlist->rowCount() > 0) {
        $message[] = 'Already added to wishlist!';
    } elseif ($check_cart->rowCount() > 0) {
        $message[] = 'Already added to cart!';
    } else {
        $insert = $conn->prepare(
            "INSERT INTO wishlist (user_id, pid, name, price, image)
             VALUES (?, ?, ?, ?, ?)"
        );
        $insert->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
        $message[] = 'Added to wishlist!';
    }
}

// ================== ADD TO CART ==================
if (isset($_POST['add_to_cart'])) {

    $pid     = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);
    $p_name  = filter_var($_POST['p_name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_qty   = filter_var($_POST['p_qty'], FILTER_SANITIZE_NUMBER_INT);

    $check_cart = $conn->prepare(
        "SELECT * FROM cart WHERE name = ? AND user_id = ?"
    );
    $check_cart->execute([$p_name, $user_id]);

    if ($check_cart->rowCount() > 0) {
        $message[] = 'Already added to cart!';
    } else {
        // Remove from wishlist if exists
        $delete_wishlist = $conn->prepare(
            "DELETE FROM wishlist WHERE name = ? AND user_id = ?"
        );
        $delete_wishlist->execute([$p_name, $user_id]);

        $insert_cart = $conn->prepare(
            "INSERT INTO cart (user_id, pid, name, price, quantity, image)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);

        $message[] = 'Added to cart!';
    }
}

// ================== GET PRODUCT ==================
$pid = $_GET['pid'] ?? null;

$product = null;
if ($pid) {
    $select_product = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $select_product->execute([$pid]);
    $product = $select_product->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quick View</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/grocery_store/public/css/style.css">
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<section class="quick-view">
    <h1 class="title">Quick View</h1>

    <?php if ($product): ?>
        <div class="prod-card" style="max-width: 600px; margin: 0 auto; padding: 40px;">
            <form method="POST">
                <div class="pc-price" style="font-size: 3rem; justify-content: center; margin-bottom: 30px;">Rs.<?= $product['price']; ?></div>
                <div class="pc-img" style="height: 300px; margin-bottom: 30px;">
                    <img src="/grocery_store/uploaded_img/<?= $product['image']; ?>" alt="<?= $product['name']; ?>">
                </div>
                <div class="pc-title" style="font-size: 2.8rem; height: auto; text-align: center; margin-bottom: 20px;"><?= $product['name']; ?></div>
                <div class="details" style="font-size: 1.6rem; color: #666; line-height: 1.8; text-align: center; margin-bottom: 30px;"><?= $product['details']; ?></div>

            <input type="hidden" name="pid" value="<?= $product['id']; ?>">
            <input type="hidden" name="p_name" value="<?= $product['name']; ?>">
            <input type="hidden" name="p_price" value="<?= $product['price']; ?>">
            <input type="hidden" name="p_image" value="<?= $product['image']; ?>">

            <input type="number" name="p_qty" min="1" value="1" class="qty">

            <div style="display:flex; gap:10px; margin-top:20px;">
                <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add to Cart</button>
                <button type="submit" name="add_to_wishlist" class="option-btn btn-wishlist" style="width:60px;"><i class="far fa-heart"></i></button>
            </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <p class="empty">No product found!</p>
    <?php endif; ?>
</section>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<script src="/grocery_store/public/js/script.js"></script>
</body>
</html>

