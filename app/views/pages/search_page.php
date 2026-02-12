<?php

require_once dirname(__DIR__, 2) . '/config/config.php';


if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: /grocery_store/index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];
$page = 'search';


if (isset($_POST['add_to_wishlist'])) {
    $pid     = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);
    $p_name  = filter_var($_POST['p_name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_SPECIAL_CHARS);

    $check_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE name=? AND user_id=?");
    $check_wishlist->execute([$p_name, $user_id]);

    if ($check_wishlist->rowCount() > 0) {
        $message[] = 'Already in wishlist!';
    } else {
        $insert_wishlist = $conn->prepare("INSERT INTO wishlist (user_id, pid, name, price, image) VALUES (?,?,?,?,?)");
        $insert_wishlist->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
        $message[] = 'Added to wishlist!';
    }
}

if (isset($_POST['add_to_cart'])) {
    $pid     = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);
    $p_name  = filter_var($_POST['p_name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_qty   = filter_var($_POST['p_qty'], FILTER_SANITIZE_NUMBER_INT);

    $check_cart = $conn->prepare("SELECT * FROM cart WHERE name=? AND user_id=?");
    $check_cart->execute([$p_name, $user_id]);

    if ($check_cart->rowCount() > 0) {
        $message[] = 'Already in cart!';
    } else {
        // Remove from wishlist if exists
        $delete_wishlist = $conn->prepare("DELETE FROM wishlist WHERE name=? AND user_id=?");
        $delete_wishlist->execute([$p_name, $user_id]);

        $insert_cart = $conn->prepare("INSERT INTO cart (user_id, pid, name, price, quantity, image) VALUES (?,?,?,?,?,?)");
        $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
        $message[] = 'Added to cart!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Products</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/grocery_store/public/css/style.css">
    <link rel="stylesheet" href="/grocery_store/public/css/no-scrollbar.css">
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<!-- ================= SEARCH RESULTS ================= -->
<section class="products" style="padding-top: 50px; min-height:100vh;">
    <div class="prod-grid section-padding">
        <?php
        $search_term = '';
        if (isset($_GET['search'])) {
            $search_term = $_GET['search'];
        } elseif (isset($_POST['search_box'])) {
            $search_term = $_POST['search_box'];
        }

        if ($search_term != ''):
            $search_box = filter_var($search_term, FILTER_SANITIZE_SPECIAL_CHARS);
            $search_box_lower = strtolower($search_box);
            
            // 1. Search in Database
            $select_products = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR category LIKE ?");
            $like_term = "%$search_box%";
            $select_products->execute([$like_term, $like_term]);
            $db_results = $select_products->fetchAll(PDO::FETCH_ASSOC);

            // 2. Search in Static Products (Latest Products)
            include __DIR__ . '/products_data.php';
            $static_results = [];
            foreach ($latest_products as $p) {
                if (strpos(strtolower($p['name']), $search_box_lower) !== false) {
                    $static_results[] = $p;
                }
            }

            // Display Database Results
            foreach ($db_results as $product):
        ?>
        <div class="prod-card">
            <form method="POST">
                <input type="hidden" name="pid" value="<?= $product['id']; ?>">
                <input type="hidden" name="p_name" value="<?= htmlspecialchars($product['name']); ?>">
                <input type="hidden" name="p_price" value="<?= htmlspecialchars($product['price']); ?>">
                <input type="hidden" name="p_image" value="<?= htmlspecialchars($product['image']); ?>">
                <input type="hidden" name="p_qty" value="1">

                <a href="/grocery_store/index.php?page=view_page&pid=<?= $product['id']; ?>" class="pc-img">
                    <img src="/grocery_store/uploaded_img/<?= htmlspecialchars($product['image']); ?>" alt="">
                </a>
                
                <div class="pc-title"><?= htmlspecialchars($product['name']); ?></div>
                <div class="pc-price">Rs.<?= htmlspecialchars($product['price']); ?></div>

                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add to Cart</button>
                </div>
            </form>
        </div>
        <?php endforeach; ?>

        <?php
            // Display Static Results
            foreach ($static_results as $product):
        ?>
        <div class="prod-card">
            <form method="POST">
                <input type="hidden" name="pid" value="<?= $product['id']; ?>">
                <input type="hidden" name="p_name" value="<?= htmlspecialchars($product['name']); ?>">
                <input type="hidden" name="p_price" value="<?= htmlspecialchars($product['price']); ?>">
                <input type="hidden" name="p_image" value="<?= htmlspecialchars($product['image']); ?>">
                <input type="hidden" name="p_qty" value="1">

                <a href="#" class="pc-img">
                    <img src="/grocery_store/public/images/<?= str_replace(' ', '%20', $product['image']) ?>" 
                         onerror="this.src='/grocery_store/public/images/orange.png'">
                </a>
                
                <div class="pc-title"><?= htmlspecialchars($product['name']); ?></div>
                <div class="pc-price">Rs.<?= htmlspecialchars($product['price']); ?></div>

                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add to Cart</button>
                </div>
            </form>
        </div>
        <?php endforeach; ?>

        <?php
            if (empty($db_results) && empty($static_results)):
                echo '<p class="empty">No results found for "'.htmlspecialchars($search_term).'"!</p>';
            endif;
        else:
            echo '<p class="empty">Search for something to see results!</p>';
        endif;
        ?>
    </div>
</section>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<script src="/grocery_store/public/js/script.js"></script>
</body>
</html>

