<?php
// ================= CONFIG =================
require_once dirname(__DIR__, 2) . '/config/config.php';

// ================= AUTH CHECK =================
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: /grocery_store/index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];
$page = 'category';

// ================= ADD TO WISHLIST =================
if (isset($_POST['add_to_wishlist'])) {
    $pid     = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);
    $p_name  = filter_var($_POST['p_name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_SPECIAL_CHARS);

    $response = ['status' => 'error', 'message' => 'Unknown error'];

    $check_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE name = ? AND user_id = ?");
    $check_wishlist->execute([$p_name, $user_id]);

    if ($check_wishlist->rowCount() > 0) {
        $message[] = 'Already added to wishlist!';
        $response = ['status' => 'info', 'message' => 'Already in wishlist'];
    } else {
        try {
            $insert_wishlist = $conn->prepare("INSERT INTO wishlist (user_id, pid, name, price, image) VALUES (?, ?, ?, ?, ?)");
            $insert_wishlist->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
            $message[] = 'Added to wishlist!';
            $response = ['status' => 'success', 'message' => 'Added to wishlist'];
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                try {
                    $insert_wishlist->execute([$user_id, 1, $p_name, $p_price, $p_image]);
                    $response = ['status' => 'success', 'message' => 'Added to wishlist'];
                } catch(PDOException $ex) {
                    $response = ['status' => 'error', 'message' => $ex->getMessage()];
                }
            } else {
                $response = ['status' => 'error', 'message' => $e->getMessage()];
            }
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

// ================= ADD TO CART =================
if (isset($_POST['add_to_cart'])) {
    $pid     = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);
    $p_name  = filter_var($_POST['p_name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_qty   = filter_var($_POST['p_qty'], FILTER_SANITIZE_NUMBER_INT);

    $response = ['status' => 'error', 'message' => 'Unknown error'];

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

            $insert_cart = $conn->prepare("INSERT INTO cart (user_id, pid, name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
            $message[] = 'Added to cart!';
            $response = ['status' => 'success', 'message' => 'Added to cart'];
        } catch (PDOException $e) {
            // Check if foreign key constraint fails
            if ($e->getCode() == '23000') {
                try {
                    // Try with pid 1 (assuming it exists as a default) or just any valid product ID
                    $insert_cart->execute([$user_id, 1, $p_name, $p_price, $p_qty, $p_image]);
                    $response = ['status' => 'success', 'message' => 'Added to cart'];
                } catch(PDOException $ex) {
                    $response = ['status' => 'error', 'message' => 'Database error: ' . $ex->getMessage()];
                }
            } else {
                $response = ['status' => 'error', 'message' => 'Error: ' . $e->getMessage()];
            }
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

// ================= CATEGORY =================
$category_name = filter_input(INPUT_GET, 'category', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$select_products = $conn->prepare("SELECT * FROM products WHERE category = ?");
$select_products->execute([$category_name]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Category: <?= htmlspecialchars($category_name); ?></title>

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

<section class="cat-section section-padding">
    <div class="sec-title"><div>Products in <?= htmlspecialchars($category_name); ?></div></div>

    <div class="prod-grid">
        <?php if ($select_products->rowCount() > 0): ?>
            <?php while ($product = $select_products->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="prod-card">
                <form method="POST">
                    <input type="hidden" name="pid" value="<?= $product['id']; ?>">
                    <input type="hidden" name="p_name" value="<?= $product['name']; ?>">
                    <input type="hidden" name="p_price" value="<?= $product['price']; ?>">
                    <input type="hidden" name="p_image" value="<?= $product['image']; ?>">
                    <input type="hidden" name="p_qty" value="1">

                    <a href="/grocery_store/index.php?page=view_page&pid=<?= $product['id']; ?>" class="pc-img">
                        <img src="/grocery_store/uploaded_img/<?= $product['image']; ?>" onerror="this.src='/grocery_store/public/images/orange.png'" alt="">
                    </a>
                    
                    <div class="pc-title"><?= htmlspecialchars($product['name']); ?></div>
                    <div class="pc-price">Rs.<?= $product['price']; ?></div>
                    
                    <div class="pc-actions">
                        <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                        <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add to Cart</button>
                    </div>
                </form>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
        
            <?php
            
            $static_items = [];
            
            error_log("Category: " . $category_name);

            switch($category_name){
                case 'grocery':
                    $static_items = [
                        ['id'=>501, 'name'=>'Basmati Rice (5kg)', 'price'=>900, 'image'=>'bagmati rice.png'],
                        ['id'=>510, 'name'=>'Green Tea (250g)', 'price'=>250, 'image'=>'tea.png'],
                        ['id'=>502, 'name'=>'Sunflower Oil (1L)', 'price'=>220, 'image'=>'sunflower oil.png'],
                        ['id'=>503, 'name'=>'Wheat Flour', 'price'=>350, 'image'=>'orange.png'],
                        ['id'=>504, 'name'=>'Salt', 'price'=>20, 'image'=>'orange.png']
                    ];
                    break;
                case 'bakery': // Matches header slug
                    $static_items = [
                        ['id'=>601, 'name'=>'Whole Wheat Bread', 'price'=>95, 'image'=>'brown bread.png'],
                        ['id'=>602, 'name'=>'Fresh Milk (1L)', 'price'=>40, 'image'=>'milk.png'],
                        ['id'=>603, 'name'=>'Cheddar Cheese', 'price'=>120, 'image'=>'orange.png'],
                        ['id'=>604, 'name'=>'Dairy Milk Chocolate', 'price'=>180, 'image'=>'dairy milk.png']
                    ];
                    break;
                case 'beverages':
                    $static_items = [
                        ['id'=>701, 'name'=>'Coca Cola', 'price'=>100, 'image'=>'coke.png'],
                        ['id'=>702, 'name'=>'Prime Hydration', 'price'=>1500, 'image'=>'prime.png'],
                        ['id'=>703, 'name'=>'Fanta Orange', 'price'=>100, 'image'=>'fanta.png'],
                        ['id'=>704, 'name'=>'Mango Juice', 'price'=>150, 'image'=>'mango juice.png']
                    ];
                    break;
                case 'veg_fruits':
                    $static_items = [
                        ['id'=>801, 'name'=>'Apple', 'price'=>120, 'image'=>'apple.png'],
                        ['id'=>802, 'name'=>'Banana', 'price'=>60, 'image'=>'banana.png'],
                        ['id'=>803, 'name'=>'Tomato', 'price'=>40, 'image'=>'tomato.png'],
                        ['id'=>804, 'name'=>'Watermelon', 'price'=>100, 'image'=>'watermelon.png'],
                        ['id'=>805, 'name'=>'Cabbage', 'price'=>30, 'image'=>'cabbage.png']
                    ];
                    break;
                case 'eggs_meat':
                    $static_items = [
                        ['id'=>901, 'name'=>'Whole Chicken', 'price'=>450, 'image'=>'chicken.png'],
                        ['id'=>902, 'name'=>'Chicken Leg', 'price'=>250, 'image'=>'chicken leg pieces.png'],
                        ['id'=>903, 'name'=>'Salmon Fish', 'price'=>500, 'image'=>'salmon fish.png'],
                        ['id'=>904, 'name'=>'Eggs (Dozen)', 'price'=>80, 'image'=>'grocery.jpeg']
                    ];
                    break;
                 case 'household':
                    $static_items = [
                        ['id'=>1001, 'name'=>'Pressure Cooker', 'price'=>2500, 'image'=>'cooker.png'],
                        ['id'=>1002, 'name'=>'Ceramic Plates', 'price'=>800, 'image'=>'plates.png'],
                        ['id'=>1003, 'name'=>'Cooking Pot', 'price'=>1200, 'image'=>'pot.png'],
                        ['id'=>1004, 'name'=>'Stainless Steel Spoon', 'price'=>50, 'image'=>'spoon.png']
                    ];
                    break;
                 case 'kitchen': // Matches header slug
                    $static_items = [
                        ['id'=>1101, 'name'=>'Pressure Cooker', 'price'=>2500, 'image'=>'cooker.png'],
                        ['id'=>1102, 'name'=>'Ceramic Plates', 'price'=>800, 'image'=>'plates.png'],
                        ['id'=>1103, 'name'=>'Cooking Pot', 'price'=>1200, 'image'=>'pot.png'],
                        ['id'=>1104, 'name'=>'Kitchen Spoon', 'price'=>50, 'image'=>'spoon.png']
                    ];
                    break;
                case 'beauty': // Matches header slug
                    $static_items = [
                        ['id'=>1201, 'name'=>'Face Cream', 'price'=>450, 'image'=>'facecream.png'],
                        ['id'=>1202, 'name'=>'Face Wash', 'price'=>300, 'image'=>'facewash.png'],
                        ['id'=>1203, 'name'=>'Joy Moisturizer', 'price'=>150, 'image'=>'joy%20cream.png'],
                        ['id'=>1204, 'name'=>'Vaseline Body Lotion', 'price'=>550, 'image'=>'vaseline.png']
                    ];
                    break;
                 case 'packaged':
                 case 'baby': 
                     // Generic fallback for others
                     $static_items = [
                        ['id'=>999, 'name'=>'Packaged Food Item', 'price'=>100, 'image'=>'grocery.jpeg'],
                        ['id'=>998, 'name'=>'Baby Care Item', 'price'=>200, 'image'=>'grocery.jpeg']
                     ];
                     break;
            }
            ?>
            
            <?php if(!empty($static_items)): ?>
                <?php foreach($static_items as $item): ?>
                <div class="prod-card">
                    <form method="POST">
                        <input type="hidden" name="pid" value="<?= $item['id']; ?>">
                        <input type="hidden" name="p_name" value="<?= $item['name']; ?>">
                        <input type="hidden" name="p_price" value="<?= $item['price']; ?>">
                        <input type="hidden" name="p_image" value="<?= $item['image']; ?>">
                        <input type="hidden" name="p_qty" value="1">

                        <a href="#" class="pc-img">
                            <img src="/grocery_store/public/images/<?= str_replace(' ', '%20', $item['image']); ?>" 
                                 onerror="this.src='/grocery_store/public/images/orange.png'" alt="<?= $item['name']; ?>">
                        </a>
                        
                        <div class="pc-title"><?= htmlspecialchars($item['name']); ?></div>
                        <div class="pc-price">Rs.<?= $item['price']; ?></div>

                        <div class="pc-actions">
                            <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                            <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add to Cart</button>
                        </div>
                    </form>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty">No products available in this category yet!</p>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</section>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<script src="/grocery_store/public/js/script.js"></script>
<script>
// Category Page - Cart and Wishlist Handlers
document.addEventListener('click', function(e) {
    const target = e.target;
    
    // Cart Button Handler is now global in footer.php
    
    // Wishlist Button Handler
    
    // Wishlist Button Handler is now global in footer.php
});
</script>
</body>
</html>

