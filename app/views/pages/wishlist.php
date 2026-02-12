<?php
// Load config (session + DB)
require_once dirname(__DIR__, 2) . '/config/config.php';

// Protect page (auth check)
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];

// ================== ADD TO CART ==================
if (isset($_POST['add_to_cart'])) {
    $pid     = filter_var($_POST['pid'], FILTER_VALIDATE_INT);
    $p_name  = filter_var($_POST['p_name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'], FILTER_VALIDATE_FLOAT);
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_SPECIAL_CHARS);
    $p_qty   = filter_var($_POST['p_qty'] ?? 1, FILTER_VALIDATE_INT);

    $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ?");
    $check_cart->execute([$p_name, $user_id]);

    if ($check_cart->rowCount() > 0) {
        $message[] = 'Already added to cart!';
    } else {
        // Remove from wishlist if exists
        $delete_wishlist = $conn->prepare("DELETE FROM wishlist WHERE name = ? AND user_id = ?");
        $delete_wishlist->execute([$p_name, $user_id]);

        $insert_cart = $conn->prepare("INSERT INTO cart (user_id, pid, name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
        $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);

        $message[] = 'Added to cart!';
    }
}

// ================== DELETE SINGLE ITEM ==================
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_item = $conn->prepare("DELETE FROM wishlist WHERE id = ? AND user_id = ?");
    $delete_item->execute([$delete_id, $user_id]);
    header('Location: index.php?page=wishlist');
    exit;
}

// ================== DELETE ALL ==================
if (isset($_GET['delete_all'])) {
    $delete_all = $conn->prepare("DELETE FROM wishlist WHERE user_id = ?");
    $delete_all->execute([$user_id]);
    header('Location: index.php?page=wishlist');
    exit;
}

// ================== FETCH WISHLIST ==================
$select_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE user_id = ?");
$select_wishlist->execute([$user_id]);
$wishlist_items = $select_wishlist->fetchAll(PDO::FETCH_ASSOC);

$grand_total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Wishlist - FreshMart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="/grocery_store/public/css/style.css?v=<?php echo time(); ?>">
    <style>
        .wishlist-section {
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
            min-height: 60vh;
        }
        
        .wish-grid-compact {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 25px;
            justify-content: center;
            margin-bottom: 40px;
        }

        .wish-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            border: 1px solid #f0f0f0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: 0.3s;
            position: relative;
        }

        .wish-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border-color: #A01239;
        }

        .wish-del-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 30px;
            height: 30px;
            line-height: 30px;
            background: #fff0f0;
            color: #e74c3c;
            border-radius: 50%;
            font-size: 1.4rem;
            text-align: center;
            transition: 0.2s;
        }

        .wish-del-btn:hover {
            background: #e74c3c;
            color: white;
        }

        .wish-img {
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .wish-img img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        .wish-title {
            font-weight: 600;
            font-size: 1.6rem;
            color: #333;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .wish-price {
            color: #A01239;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .wish-btn-add {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            background: #333;
            color: white;
            font-size: 1.4rem;
            font-weight: 600;
            transition: 0.2s;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .wish-btn-add:hover {
            background: #A01239;
        }

        .empty-wish {
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        }

        .wish-actions {
            margin-top: 40px;
            display: flex;
            justify-content: center;
            gap: 15px;
            border-top: 1px solid #eee;
            padding-top: 30px;
        }
    </style>
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<section class="section-padding wishlist-section">
    <h1 class="title" style="margin-bottom: 10px;">My Wishlist</h1>
    <p style="color:#666; font-size:1.6rem; margin-bottom:40px;">Your saved items for later</p>

    <div class="wish-grid-compact">
        <?php if (!empty($wishlist_items)): ?>
            <?php foreach ($wishlist_items as $item): ?>
                <div class="wish-card">
                    <form method="POST">
                        <a href="index.php?page=wishlist&delete=<?= $item['id']; ?>"
                           class="wish-del-btn fas fa-times"
                           onclick="return confirm('Remove this item?');"></a>
                        
                        <a href="index.php?page=view&pid=<?= $item['pid']; ?>" class="wish-img">
                            <?php
                                $img_name = $item['image'];
                                $img_path = "/grocery_store/uploaded_img/" . $img_name;
                                $static_assets = ['apple.png', 'banana.png', 'orange.png', 'strawberry.png', 'watermelon.png', 'green grapes.png', 'blue grapes.png', 'lichi.png', 'tomato.png', 'Capsicum.png', 'carrot.png', 'cabbage.png', 'broccoli.png', 'cauliflower.png', 'red papper.png', 'bagmati rice.png', 'brown bread.png', 'tea.png', 'sunflower oil.png', 'chicken.png', 'chicken leg pieces.png', 'beaf steak.png', 'salmon fish.png', 'oily fishes.png', 'semon fish.png', 'coke.png', 'fanta.png', 'prime.png', 'dairy milk.png', 'mango juice.png', 'milk.png', 'facecream.png', 'facewash.png', 'joy cream.png', 'moistuzer.png', 'vaseline.png', 'cooker.png', 'plates.png', 'pot.png', 'spoon.png', 'grocery.jpeg'];
                                if(in_array($img_name, $static_assets)) {
                                    $img_path = "/grocery_store/public/images/" . str_replace(' ', '%20', $img_name);
                                }
                            ?>
                            <img src="<?= $img_path; ?>" onerror="this.src='/grocery_store/public/images/orange.png'" alt="<?= $item['name']; ?>">
                        </a>
                        
                        <div class="wish-title"><?= htmlspecialchars($item['name']); ?></div>
                        <div class="wish-price">Rs.<?= number_format($item['price'], 2); ?></div>

                        <input type="hidden" name="p_qty" value="1">
                        <input type="hidden" name="pid" value="<?= $item['pid']; ?>">
                        <input type="hidden" name="p_name" value="<?= $item['name']; ?>">
                        <input type="hidden" name="p_price" value="<?= $item['price']; ?>">
                        <input type="hidden" name="p_image" value="<?= $item['image']; ?>">
                        
                        <button type="submit" name="add_to_cart" class="btn-primary" style="width:100%; border-radius:8px; text-transform:uppercase; font-weight:700;">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-wish" style="grid-column: 1/-1;">
                <i class="fas fa-heart-broken" style="font-size: 5rem; color: #ddd; margin-bottom: 20px;"></i>
                <h3 style="font-size: 2rem; color: #444; margin-bottom: 10px;">Wishlist is empty</h3>
                <p style="font-size: 1.6rem; color: #888; margin-bottom: 25px;">You haven't saved any items yet.</p>
                <a href="index.php?page=shop" class="btn-primary">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($wishlist_items)): ?>
    <div class="wish-actions">
        <a href="index.php?page=shop" class="btn-outline">Continue Shopping</a>
        <a href="index.php?page=wishlist&delete_all" class="btn-danger" 
           onclick="return confirm('Clear your entire wishlist?');">Clear Wishlist</a>
    </div>
    <?php endif; ?>
</section>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<script src="/grocery_store/public/js/script.js"></script>
</body>
</html>

