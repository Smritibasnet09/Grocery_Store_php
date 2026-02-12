<?php
// ================== CONFIG ==================
require_once dirname(__DIR__, 2) . '/config/config.php';

// ================== AUTH CHECK ==================
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: /grocery_store/index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];

// ================== ADD TO WISHLIST ==================
if (isset($_POST['add_to_wishlist'])) {
    // Sanitize inputs
    $pid     = filter_var($_POST['pid'] ?? 0, FILTER_VALIDATE_INT);
    $p_name  = filter_var($_POST['p_name'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'] ?? 0, FILTER_VALIDATE_FLOAT);
    $p_image = filter_var($_POST['p_image'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

    $response = ['status' => 'error', 'message' => 'Unknown error'];

    // Check if already in wishlist or cart
    $check_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE name = ? AND user_id = ?");
    $check_wishlist->execute([$p_name, $user_id]);

    $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ?");
    $check_cart->execute([$p_name, $user_id]);

    if ($check_wishlist->rowCount() > 0) {
        $message[] = 'Already added to wishlist!';
        $response = ['status' => 'info', 'message' => 'Already in wishlist'];
    } elseif ($check_cart->rowCount() > 0) {
        $message[] = 'Already added to cart!';
        $response = ['status' => 'info', 'message' => 'Already in cart'];
    } else {
        try {
            $insert = $conn->prepare(
                "INSERT INTO wishlist (user_id, pid, name, price, image)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $insert->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
            $message[] = 'Added to wishlist!';
            $response = ['status' => 'success', 'message' => 'Added to wishlist'];
        } catch (PDOException $e) {
            $message[] = 'Error: ' . $e->getMessage();
            $response = ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
    
    // AJAX RESPONSE
    if(isset($_POST['ajax_request'])) {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

// ================== ADD TO CART ==================
if (isset($_POST['add_to_cart'])) {
    // Sanitize inputs
    $pid     = filter_var($_POST['pid'] ?? 0, FILTER_VALIDATE_INT);
    $p_name  = filter_var($_POST['p_name'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'] ?? 0, FILTER_VALIDATE_FLOAT);
    $p_image = filter_var($_POST['p_image'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $p_qty   = filter_var($_POST['p_qty'] ?? 1, FILTER_VALIDATE_INT);

    $response = ['status' => 'error', 'message' => 'Unknown error'];

    // Check if already in cart
    $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ?");
    $check_cart->execute([$p_name, $user_id]);

    if ($check_cart->rowCount() > 0) {
        $message[] = 'Already added to cart!';
        $response = ['status' => 'info', 'message' => 'Already in cart'];
    } else {
        try {
            // Remove from wishlist if exists
            $delete_wishlist = $conn->prepare("DELETE FROM wishlist WHERE name = ? AND user_id = ?");
            $delete_wishlist->execute([$p_name, $user_id]);

            // Add to cart
            $insert_cart = $conn->prepare(
                "INSERT INTO cart (user_id, pid, name, price, quantity, image)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);

            $message[] = 'Added to cart!';
            $response = ['status' => 'success', 'message' => 'Added to cart'];
        } catch (PDOException $e) {
            $message[] = 'Error: ' . $e->getMessage();
            $response = ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
    
    // AJAX RESPONSE
    if(isset($_POST['ajax_request'])) {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop - FreshMart</title>
    <!-- Font Awesome -->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/grocery_store/public/css/style.css">
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<!-- ================= CATEGORY ================= -->
<section class="p-category">
    <a href="/grocery_store/index.php?page=category&category=fruits">Fruits</a>
    <a href="/grocery_store/index.php?page=category&category=vegitables">Vegetables</a>
    <a href="/grocery_store/index.php?page=category&category=fish">Fish</a>
    <a href="/grocery_store/index.php?page=category&category=meat">Meat</a>
</section>

<!-- ================= PRODUCTS ================= -->
<section class="products">
    <h1 class="title">All Products</h1>
    <div class="prod-grid section-padding">
        <?php
        $products = $conn->prepare("SELECT * FROM products");
        $products->execute();

        if ($products->rowCount() > 0):
            while ($row = $products->fetch(PDO::FETCH_ASSOC)):
        ?>
        <div class="prod-card">
            <form method="POST">
                <input type="hidden" name="pid" value="<?= $row['id']; ?>">
                <input type="hidden" name="p_name" value="<?= htmlspecialchars($row['name']); ?>">
                <input type="hidden" name="p_price" value="<?= $row['price']; ?>">
                <input type="hidden" name="p_image" value="<?= htmlspecialchars($row['image']); ?>">
                <input type="hidden" name="p_qty" value="1">

                <a href="/grocery_store/index.php?page=view&pid=<?= $row['id']; ?>" class="pc-img">
                    <img src="/grocery_store/uploaded_img/<?= htmlspecialchars($row['image']); ?>" alt="">
                </a>
                
                <div class="pc-title"><?= htmlspecialchars($row['name']); ?></div>
                <div class="pc-price">Rs.<?= number_format($row['price'], 2); ?></div>

                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add to Cart</button>
                </div>
            </form>
        </div>
        <?php
            endwhile;
        else:
            echo '<p class="empty">No products found</p>';
        endif;
        ?>
    </div>
</section>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<script src="/grocery_store/public/js/script.js"></script>
<script>
// Products Page - Cart and Wishlist Handlers are now in footer.php
</script>
</body>
</html>

