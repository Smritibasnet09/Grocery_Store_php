<?php
// ================= CONFIG =================
require_once dirname(__DIR__, 2) . '/config/config.php';

// ================= AUTH CHECK =================
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];

// ================= DELETE ITEM =================
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_cart_item = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $delete_cart_item->execute([$delete_id, $user_id]);
    header('Location: index.php?page=cart');
    exit;
}

// ================= DELETE ALL =================
if (isset($_GET['delete_all'])) {
    $delete_cart_item = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $delete_cart_item->execute([$user_id]);
    header('Location: index.php?page=cart');
    exit;
}

// ================= UPDATE QUANTITY =================
if (isset($_POST['update_qty'])) {
    $cart_id = $_POST['cart_id'];
    $p_qty = filter_var($_POST['p_qty'], FILTER_VALIDATE_INT);
    if($p_qty > 0) {
        $update_qty = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $update_qty->execute([$p_qty, $cart_id, $user_id]);
    }
    header('Location: index.php?page=cart');
    exit;
}

// ================= FETCH CART ITEMS =================
$select_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
$select_cart->execute([$user_id]);
$cart_items = $select_cart->fetchAll(PDO::FETCH_ASSOC);
$item_count = count($cart_items);
$grand_total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart - FreshMart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/grocery_store/public/css/style.css">
    <style>
        .cart-page { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }
        .cart-layout { display: grid; grid-template-columns: 1fr 350px; gap: 30px; align-items: start; }
        @media(max-width: 991px) { .cart-layout { grid-template-columns: 1fr; } }
        
        /* Cart Header */
        .cart-header { display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; background: #fff; border: 1px solid #eee; border-radius: 8px 8px 0 0; border-bottom: 2px solid #A01239; }
        .cart-header-left { display: flex; align-items: center; gap: 15px; }
        .cart-header h5 { margin: 0; font-size: 1.6rem; font-weight: 600; color: #333; }
        .delete-all-btn { color: #A01239; font-size: 1.4rem; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 5px; }
        .delete-all-btn:hover { color: #7f0e2d; }
        
        /* Cart Items */
        .cart-items-wrap { background: #fff; border: 1px solid #eee; border-top: none; border-radius: 0 0 8px 8px; }
        .cart-item { display: grid; grid-template-columns: 100px 1fr 120px 130px 80px; gap: 20px; align-items: center; padding: 20px; border-bottom: 1px solid #f5f5f5; }
        .cart-item:last-child { border-bottom: none; }
        @media(max-width: 768px) { .cart-item { grid-template-columns: 80px 1fr; gap: 15px; } .cart-item-price, .cart-item-qty, .cart-item-actions { grid-column: 1/-1; } }
        
        .cart-item-img { width: 90px; height: 90px; object-fit: contain; border-radius: 8px; background: #f9f9f9; padding: 5px; }
        .cart-item-info h4 { font-size: 1.5rem; font-weight: 600; color: #333; margin-bottom: 5px; line-height: 1.3; }
        .cart-item-info .brand { font-size: 1.2rem; color: #888; }
        .cart-item-info .stock { font-size: 1.2rem; color: #27ae60; margin-top: 5px; }
        
        .cart-item-price { text-align: center; }
        .cart-item-price .current { font-size: 1.8rem; font-weight: 700; color: #A01239; }
        .cart-item-price .original { font-size: 1.3rem; color: #999; text-decoration: line-through; }
        
        .cart-item-qty { display: flex; align-items: center; justify-content: center; gap: 0; }
        .qty-btn { width: 32px; height: 32px; border: 1px solid #ddd; background: #fff; cursor: pointer; font-size: 1.4rem; color: #666; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        .qty-btn:hover { background: #A01239; color: #fff; border-color: #A01239; }
        .qty-btn:first-child { border-radius: 4px 0 0 4px; }
        .qty-btn:last-child { border-radius: 0 4px 4px 0; }
        .qty-value { width: 45px; height: 32px; border: 1px solid #ddd; border-left: none; border-right: none; text-align: center; font-size: 1.4rem; font-weight: 600; color: #333; display: flex; align-items: center; justify-content: center; }
        
        .cart-item-actions { display: flex; gap: 15px; justify-content: center; }
        .cart-item-actions a { color: #bbb; font-size: 1.8rem; transition: 0.2s; }
        .cart-item-actions a:hover { color: #A01239; }
        .cart-item-actions .delete-btn:hover { color: #A01239; }
        
        /* Order Summary */
        .order-summary { background: #fff; border: 1px solid #eee; border-radius: 8px; padding: 25px; position: sticky; top: 100px; }
        .order-summary h3 { font-size: 1.8rem; font-weight: 700; color: #333; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #eee; }
        .summary-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; font-size: 1.4rem; }
        .summary-row .label { color: #666; }
        .summary-row .value { font-weight: 600; color: #333; }
        .summary-row.total { margin-top: 20px; padding-top: 15px; border-top: 2px solid #eee; font-size: 1.6rem; }
        .summary-row.total .value { color: #A01239; font-size: 2rem; font-weight: 800; }
        
        .voucher-input { display: flex; gap: 10px; margin: 20px 0; }
        .voucher-input input { flex: 1; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 1.3rem; }
        .voucher-input button { padding: 12px 20px; background: #A01239; color: #fff; border: none; border-radius: 6px; font-weight: 600; font-size: 1.3rem; cursor: pointer; transition: 0.2s; }
        .voucher-input button:hover { background: #7f0e2d; }
        
        .checkout-btn { display: block; width: 100%; padding: 16px; background: #A01239; color: #fff; text-align: center; border-radius: 6px; font-size: 1.5rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; transition: 0.2s; margin-top: 15px; border: none; cursor: pointer; }
        .checkout-btn:hover { background: #7f0e2d; color: #fff; }
        
        .empty-cart { text-align: center; padding: 60px 20px; background: #fff; border-radius: 8px; }
        .empty-cart i { font-size: 6rem; color: #ddd; margin-bottom: 20px; }
        .empty-cart h3 { font-size: 2rem; color: #666; margin-bottom: 10px; }
        .empty-cart p { font-size: 1.4rem; color: #999; margin-bottom: 25px; }
    </style>
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="cart-page">
    <?php if ($item_count > 0): ?>
    <div class="cart-layout">
        <!-- LEFT: Cart Items -->
        <div class="cart-items-section">
            <div class="cart-header">
                <div class="cart-header-left">
                    <h5><i class="fas fa-shopping-cart"></i> My Cart (<?= $item_count ?> item<?= $item_count > 1 ? 's' : '' ?>)</h5>
                </div>
                <a href="index.php?page=cart&delete_all" class="delete-all-btn" onclick="return confirm('Empty your entire cart?');">
                    <i class="far fa-trash-alt"></i> DELETE ALL
                </a>
            </div>
            
            <div class="cart-items-wrap">
                <?php foreach ($cart_items as $item): 
                    $sub_total = $item['price'] * $item['quantity'];
                    $grand_total += $sub_total;
                    
                    $img_name = $item['image'];
                    $img_path = "/grocery_store/uploaded_img/" . $img_name;
                    $static_assets = ['apple.png', 'banana.png', 'orange.png', 'strawberry.png', 'watermelon.png', 'green grapes.png', 'blue grapes.png', 'lichi.png', 'tomato.png', 'Capsicum.png', 'carrot.png', 'cabbage.png', 'broccoli.png', 'cauliflower.png', 'red papper.png', 'bagmati rice.png', 'brown bread.png', 'tea.png', 'sunflower oil.png', 'chicken.png', 'chicken leg pieces.png', 'beaf steak.png', 'salmon fish.png', 'oily fishes.png', 'semon fish.png', 'coke.png', 'fanta.png', 'prime.png', 'dairy milk.png', 'mango juice.png', 'milk.png', 'facecream.png', 'facewash.png', 'joy cream.png', 'moistuzer.png', 'vaseline.png', 'cooker.png', 'plates.png', 'pot.png', 'spoon.png', 'grocery.jpeg'];
                    if(in_array($img_name, $static_assets)) {
                        $img_path = "/grocery_store/public/images/" . str_replace(' ', '%20', $img_name);
                    }
                ?>
                <div class="cart-item">
                    <img src="<?= $img_path ?>" onerror="this.src='/grocery_store/public/images/orange.png'" alt="<?= htmlspecialchars($item['name']) ?>" class="cart-item-img">
                    
                    <div class="cart-item-info">
                        <h4><?= htmlspecialchars($item['name']) ?></h4>
                        <div class="brand">FreshMart</div>
                        <div class="stock"><i class="fas fa-check-circle"></i> In Stock</div>
                    </div>
                    
                    <div class="cart-item-price">
                        <div class="current">Rs. <?= number_format($item['price']) ?></div>
                    </div>
                    
                    <div class="cart-item-qty">
                        <form action="" method="POST" style="display:contents;" id="qty-form-<?= $item['id'] ?>">
                            <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="p_qty" id="qty-input-<?= $item['id'] ?>" value="<?= $item['quantity'] ?>">
                            <button type="button" class="qty-btn" onclick="updateQty(<?= $item['id'] ?>, -1)">−</button>
                            <span class="qty-value" id="qty-display-<?= $item['id'] ?>"><?= $item['quantity'] ?></span>
                            <button type="button" class="qty-btn" onclick="updateQty(<?= $item['id'] ?>, 1)">+</button>
                        </form>
                    </div>
                    
                    <div class="cart-item-actions">
                        <a href="index.php?page=cart&delete=<?= $item['id'] ?>" class="delete-btn" title="Remove" onclick="return confirm('Remove this item?');"><i class="far fa-trash-alt"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- RIGHT: Order Summary -->
        <div class="order-summary">
            <h3>Order Summary</h3>
            
            <div class="summary-row">
                <span class="label">Subtotal (<?= $item_count ?> items)</span>
                <span class="value">Rs. <?= number_format($grand_total) ?></span>
            </div>
            
            <div class="summary-row">
                <span class="label">Shipping Fee</span>
                <span class="value" style="color: #27ae60;">FREE</span>
            </div>
            
            <div class="voucher-input">
                <input type="text" placeholder="Enter Voucher Code">
                <button type="button">APPLY</button>
            </div>
            
            <div class="summary-row total">
                <span class="label">Total</span>
                <span class="value">Rs. <?= number_format($grand_total) ?></span>
            </div>
            
            <a href="index.php?page=checkout" class="checkout-btn">
                PROCEED TO CHECKOUT (<?= $item_count ?>)
            </a>
        </div>
    </div>
    
    <?php else: ?>
    <div class="empty-cart">
        <i class="fas fa-shopping-cart"></i>
        <h3>Your cart is empty</h3>
        <p>Looks like you haven't added anything to your cart yet</p>
        <a href="index.php?page=home" class="btn-primary" style="padding: 15px 40px; font-size: 1.5rem;">Start Shopping</a>
    </div>
    <?php endif; ?>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<script>
function updateQty(cartId, change) {
    const input = document.getElementById('qty-input-' + cartId);
    const display = document.getElementById('qty-display-' + cartId);
    let qty = parseInt(input.value) + change;
    if (qty < 1) qty = 1;
    input.value = qty;
    display.textContent = qty;
    
    // Auto-submit after a short delay
    clearTimeout(window.qtyTimeout);
    window.qtyTimeout = setTimeout(() => {
        const form = document.getElementById('qty-form-' + cartId);
        const hiddenSubmit = document.createElement('input');
        hiddenSubmit.type = 'hidden';
        hiddenSubmit.name = 'update_qty';
        hiddenSubmit.value = '1';
        form.appendChild(hiddenSubmit);
        form.submit();
    }, 800);
}
</script>

</body>
</html>

