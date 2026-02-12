<?php

$user_id = $_SESSION['user_id'] ?? null;
$admin_id = $_SESSION['admin_id'] ?? null;

if ($user_id || $admin_id) {
    $current_id = $user_id ?? $admin_id;
    
    $count_cart_items = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
    $count_cart_items->execute([$current_id]);
    $cart_count = $count_cart_items->rowCount();

    $count_wishlist_items = $conn->prepare("SELECT * FROM wishlist WHERE user_id = ?");
    $count_wishlist_items->execute([$current_id]);
    $wishlist_count = $count_wishlist_items->rowCount();

    if ($user_id) {
        $select_profile = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $select_profile->execute([$user_id]);
        $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
    } else {
        $select_profile = $conn->prepare("SELECT * FROM admin WHERE id = ?");
        $select_profile->execute([$admin_id]);
        $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
    }
} else {
    $cart_count = 0;
    $wishlist_count = 0;
    $fetch_profile = null;
}


echo '<div class="toast-container"></div>'; 


$all_messages = [];
if(isset($message)) $all_messages = array_merge($all_messages, $message);
if(isset($_SESSION['messages'])) {
    $all_messages = array_merge($all_messages, $_SESSION['messages']);
    unset($_SESSION['messages']); 
}

if(!empty($all_messages)){
   foreach($all_messages as $msg){
      $type = (strpos(strtolower($msg), 'error') !== false || strpos(strtolower($msg), 'empty') !== false) ? 'error' : 'success';
      $title = ($type === 'success') ? 'Success' : 'Notice';
      echo "
      <script>
         document.addEventListener('DOMContentLoaded', () => {
            if(window.showToast) {
                showToast('$title', '$msg', '$type');
            } else {
                console.error('showToast function not found');
            }
         });
      </script>";
   }
}


if(isset($_SESSION['order_success_number'])) {
    $num = $_SESSION['order_success_number'];
    unset($_SESSION['order_success_number']);
    ?>
    <style>
        .order-modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6); display: flex; align-items: center; justify-content: center;
            z-index: 10000; backdrop-filter: blur(5px); animation: fadeInOverlay 0.3s ease;
        }
        .order-modal {
            background: white; width: 90%; max-width: 500px; padding: 45px 30px;
            border-radius: 20px; text-align: center; position: relative;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3); animation: modalSlideDown 0.4s cubic-bezier(0.18, 0.89, 0.32, 1.28);
        }
        .order-modal-content { font-size: 1.8rem; color: #333; line-height: 1.6; margin-bottom: 30px; font-family: 'Poppins', sans-serif; }
        .order-modal-btn { 
            background: #c62828; color: white; width: 100%; padding: 16px; 
            font-size: 1.7rem; font-weight: 700; border: none; border-radius: 10px; cursor: pointer;
            transition: 0.3s;
        }
        .order-modal-btn:hover { background: #a0122e; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(198, 40, 40, 0.3); }
        .close-x { position: absolute; top: 20px; right: 20px; font-size: 2.2rem; color: #bbb; cursor: pointer; }
        @keyframes fadeInOverlay { from { opacity: 0; } to { opacity: 1; } }
        @keyframes modalSlideDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
    <div class="order-modal-overlay" id="orderModalOverlay">
        <div class="order-modal">
            <i class="fas fa-times close-x" onclick="document.getElementById('orderModalOverlay').remove()"></i>
            <div class="order-modal-content">
                We have received your order.<br>
                We will call you shortly on <b style="color:#000; font-weight:800;"><?= htmlspecialchars($num) ?></b> to confirm the order.
            </div>
            <button class="order-modal-btn" onclick="document.getElementById('orderModalOverlay').remove()">Okay!</button>
        </div>
    </div>
    <?php
}
?>


<header class="custom-header">
    <div class="header-container">
        <!-- Logo -->
        <a href="index.php?page=home" class="logo">
            <i class="fas fa-shopping-basket"></i> FreshMart
        </a>
        
        <!-- Search -->
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <form action="index.php" method="GET" style="margin:0;">
                <input type="hidden" name="page" value="search">
                <input type="text" name="search" placeholder="Search for products or categories...">
            </form>
        </div>
        
        <!-- Actions -->
        <div class="header-actions">
            <div class="support-info">
                <i class="fas fa-phone-alt"></i>
                <div style="line-height:1.2;">
                    <div style="font-size:10px;opacity:0.8;">ORDER AT</div>
                    <div>1800-123-4567</div>
                </div>
            </div>
            
            <a href="index.php?page=wishlist" class="action-icon" title="Wishlist">
                <i class="fas fa-heart"></i>
                <div class="badge-count"><?= $wishlist_count ?></div>
            </a>

            <a href="index.php?page=cart" class="action-icon" title="My Cart" onclick="event.preventDefault(); toggleSideCart();">
                <i class="fas fa-shopping-cart"></i>
                <div class="badge-count"><?= $cart_count ?></div>
            </a>
            
            <div class="login-btn-wrap" onclick="toggleProfileMenu()" style="position:relative;cursor:pointer;">
                <i class="far fa-user"></i> 
                <?php if($fetch_profile): ?>
                    <?= explode(' ', $fetch_profile['name'])[0] ?>
                    
                    <!-- PROFILE DROPDOWN -->
                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="pd-header">
                            <div class="pd-name"><?= htmlspecialchars($fetch_profile['name']) ?></div>
                            <div class="pd-email"><?= htmlspecialchars($fetch_profile['email']) ?></div>
                        </div>
                        <div class="pd-links">
                            <a href="index.php?page=profile"><i class="far fa-user"></i> My Profile</a>
                            <a href="index.php?page=user_profile_update"><i class="fas fa-cog"></i> Settings</a>
                            <a href="index.php?page=logout" class="pd-logout"><i class="fas fa-sign-out-alt"></i> Log out</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="index.php?page=login" style="color:inherit;">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<?php if (isset($page) && ($page === 'home' || $page === 'category' || $page === 'shop')): ?>

<div class="category-bar">
    <div class="cat-container">
        <div class="nav-links-wrap">
            <?php
            $cats = [
                'grocery' => 'Grocery',
                'bakery' => 'Bakery & Dairy',
                'beverages' => 'Beverage',
                'eggs_meat' => 'Eggs & Meat',
                'household' => 'Household Items',
                'kitchen' => 'Kitchen & Pet Food',
                'packaged' => 'Packaged Food',
                'baby' => 'The Baby Store',
                'beauty' => 'The Beauty Store',
                'veg_fruits' => 'Veg & Fruits'
            ];
            foreach($cats as $slug => $label):
            ?>
                <a href="index.php?page=category&category=<?= $slug ?>">
                   <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function toggleProfileMenu(){
    const menu = document.getElementById('profileDropdown');
    if(menu) menu.classList.toggle('active');
}
// Close on outside click
document.addEventListener('click', function(e){
    const btn = document.querySelector('.login-btn-wrap');
    const menu = document.getElementById('profileDropdown');
    if(btn && menu && !btn.contains(e.target)){
        menu.classList.remove('active');
    }
});
</script>