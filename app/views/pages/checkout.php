<?php
// ================= CONFIG =================
require_once dirname(__DIR__, 2) . '/config/config.php';

// ================= AUTH CHECK =================
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];

// ================= PLACE ORDER =================
if (isset($_POST['order'])) {
    $name   = filter_var($_POST['name'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $number = filter_var($_POST['number'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $email  = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $method = filter_var($_POST['method'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

    $flat    = filter_var($_POST['flat'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $street  = filter_var($_POST['street'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $city    = filter_var($_POST['city'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $state   = filter_var($_POST['state'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $country = filter_var($_POST['country'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $pin     = filter_var($_POST['pin_code'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

    $address = "flat no. $flat $street $city $state $country - $pin";
    $placed_on = date('d-M-Y');

    $cart_total = 0;
    $cart_products = [];

    $cart_query = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
    $cart_query->execute([$user_id]);

    if ($cart_query->rowCount() > 0) {
        while ($cart_item = $cart_query->fetch(PDO::FETCH_ASSOC)) {
            $cart_products[] = $cart_item['name'] . ' (' . $cart_item['quantity'] . ')';
            $cart_total += ($cart_item['price'] * $cart_item['quantity']);
        }
    }

    $total_products = implode(', ', $cart_products);

    if ($cart_total == 0) {
        $message[] = 'Your cart is empty!';
    } else {
        $insert_order = $conn->prepare("INSERT INTO orders (user_id, name, number, email, method, address, total_products, total_price, placed_on) VALUES (?,?,?,?,?,?,?,?,?)");
        $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $cart_total, $placed_on]);

        $delete_cart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $delete_cart->execute([$user_id]);

        $_SESSION['order_success_number'] = $number;
        header('Location: index.php?page=home');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - FreshMart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/grocery_store/public/css/style.css?v=<?= time() ?>">
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="section-padding">


    <form action="" method="POST">
        <div class="checkout-grid">
            
            <!-- BILLING DETAILS -->
            <div class="c-card">
                <div class="h-title"><i class="fas fa-id-card" style="margin-right:10px; color:var(--brand-red);"></i> Billing Details</div>
                
                <div class="row">
                    <div class="col-md-6 form-grp">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-ctrl" placeholder="Your Name" required>
                    </div>
                    <div class="col-md-6 form-grp">
                        <label class="form-label">Phone Number</label>
                        <input type="number" name="number" class="form-ctrl" placeholder="98XXXXXXXX" required>
                    </div>
                </div>
                
                <div class="form-grp">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-ctrl" placeholder="email@example.com" required>
                </div>
                
                <div class="form-grp">
                    <label class="form-label">Payment Method</label>
                    <select name="method" class="form-ctrl" required>
                        <option value="cash on delivery">Cash on Delivery (COD)</option>
                        <option value="credit card">Credit / Debit Card</option>
                        <option value="upi">UPI / Mobile Wallet</option>
                        <option value="paypal">PayPal</option>
                    </select>
                </div>
                
                <div class="h-title" style="margin-top:30px;"><i class="fas fa-truck" style="margin-right:10px; color:var(--brand-red);"></i> Shipping Address</div>
                
                <div class="row">
                    <div class="col-md-6 form-grp">
                        <label class="form-label">Flat / House No.</label>
                        <input type="text" name="flat" class="form-ctrl" placeholder="e.g. 101-B" required>
                    </div>
                    <div class="col-md-6 form-grp">
                        <label class="form-label">Street / Area</label>
                        <input type="text" name="street" class="form-ctrl" placeholder="e.g. MG Road" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 form-grp">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-ctrl" placeholder="City" required>
                    </div>
                    <div class="col-md-4 form-grp">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-ctrl" placeholder="State" required>
                    </div>
                    <div class="col-md-4 form-grp">
                        <label class="form-label">Pincode</label>
                        <input type="number" name="pin_code" class="form-ctrl" placeholder="XXXXXX" required>
                    </div>
                </div>
                
                <div class="form-grp">
                     <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-ctrl" value="Nepal" required>
                </div>
            </div>
            
            <!-- ORDER SUMMARY -->
            <div>
                <div class="c-card" style="position: sticky; top: 100px;">
                    <div class="h-title"><i class="fas fa-shopping-basket" style="margin-right:10px; color:var(--brand-red);"></i> Order Summary</div>
                    
                    <div style="max-height: 400px; overflow-y: auto; padding-right: 10px; margin-bottom: 20px;">
                        <?php
                        $cart_grand_total = 0;
                        $select_cart_items = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
                        $select_cart_items->execute([$user_id]);
                        if($select_cart_items->rowCount() > 0){
                            while($item = $select_cart_items->fetch(PDO::FETCH_ASSOC)){
                                $sub = $item['price'] * $item['quantity'];
                                $cart_grand_total += $sub;
                        ?>
                        <div class="order-summ-item">
                            <div style="font-weight: 500;"><?= htmlspecialchars($item['name']); ?> <span style="font-size:1.1rem; color:#888;">x<?= $item['quantity']; ?></span></div>
                            <div style="font-weight: 700; color:#555;">Rs.<?= number_format($sub, 2); ?></div>
                        </div>
                        <?php 
                            }
                        } else {
                            echo '<p style="text-align:center; color:#999; padding:20px;">Your cart is empty.</p>';
                        }
                        ?>
                    </div>
                    
                    <div class="total-pay-row">
                        <span>Total Payable</span>
                        <span>Rs.<?= number_format($cart_grand_total, 2); ?></span>
                    </div>
                    
                    <button type="submit" name="order" class="btn-primary" style="width:100%; margin-top:25px; padding:18px; font-size:1.6rem;" <?= ($cart_grand_total > 0)?'':'disabled style="opacity:0.6;cursor:not-allowed;"'; ?>>
                        PLACE ORDER NOW
                    </button>
                    
                    <div style="margin-top: 20px; text-align: center; color: #888; font-size: 1.25rem;">
                        <i class="fas fa-shield-alt"></i> 100% SECURE CHECKOUT
                    </div>
                    
                    <a href="index.php?page=cart" style="display:block; text-align:center; margin-top:20px; font-size:1.3rem; color:var(--brand-blue); text-decoration:underline;">
                        Return to Cart
                    </a>
                </div>
            </div>
            
        </div>
    </form>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

</body>
</html>

