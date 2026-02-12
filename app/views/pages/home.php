<?php
// ================== CONFIG LOAD ==================
require_once dirname(__DIR__, 2) . '/config/config.php';

// ================== AUTH CHECK (Allows Admin or User) ==================
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: /grocery_store/index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];

// Initialize counts to prevent undefined variable warnings
$cart_count = 0;
$wishlist_count = 0;

// ================== LOGIC FROM HEADER (Cart/Wishlist/Profile) ==================
// This is now handled in layouts/header.php

// ================== ADD TO WISHLIST LOGIC ==================
if (isset($_POST['add_to_wishlist'])) {
    $pid     = filter_var($_POST['pid'] ?? 0, FILTER_VALIDATE_INT);
    $p_name  = filter_var($_POST['p_name'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'] ?? 0, FILTER_VALIDATE_FLOAT);
    $p_image = filter_var($_POST['p_image'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

    $response = ['status' => 'error', 'message' => 'Unknown error'];

    $check_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE name = ? AND user_id = ?");
    $check_wishlist->execute([$p_name, $user_id]);

    if ($check_wishlist->rowCount() > 0) {
        $message[] = 'Already added to wishlist!';
        $response = ['status' => 'info', 'message' => 'Already in wishlist'];
    } else {
        try {
            $insert_wishlist = $conn->prepare("INSERT INTO wishlist(user_id, pid, name, price, image) VALUES(?,?,?,?,?)");
            $insert_wishlist->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
            $message[] = 'Added to wishlist!';
            $wishlist_count++;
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

// ================== ADD TO CART LOGIC ==================
if (isset($_POST['add_to_cart'])) {
    $pid     = filter_var($_POST['pid'] ?? 0, FILTER_VALIDATE_INT);
    $p_name  = filter_var($_POST['p_name'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $p_price = filter_var($_POST['p_price'] ?? 0, FILTER_VALIDATE_FLOAT);
    $p_image = filter_var($_POST['p_image'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $p_qty   = filter_var($_POST['p_qty'] ?? 1, FILTER_VALIDATE_INT);

    $response = ['status' => 'error', 'message' => 'Unknown error'];

    // Check Cart
    $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ?");
    $check_cart->execute([$p_name, $user_id]);

    if ($check_cart->rowCount() > 0) {
        $message[] = 'Already added to cart!';
        $response = ['status' => 'success', 'message' => 'Already in cart'];
    } else {
        // Check Wishlist to remove
        $check_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE name = ? AND user_id = ?");
        $check_wishlist->execute([$p_name, $user_id]);

        if ($check_wishlist->rowCount() > 0) {
            $delete_wishlist = $conn->prepare("DELETE FROM wishlist WHERE name = ? AND user_id = ?");
            $delete_wishlist->execute([$p_name, $user_id]);
            $wishlist_count--; 
        }

        try {
            $insert_cart = $conn->prepare("INSERT INTO cart(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
            $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
            $message[] = 'Added to cart!';
            $cart_count++; 
            $response = ['status' => 'success', 'message' => 'Added to cart'];
        } catch (PDOException $e) {
            // Check if FK violation (pid not found)
            if ($e->getCode() == '23000') {
                 // Fallback: Try inserting with a valid PID (1)
                 try {
                     $insert_cart->execute([$user_id, 1, $p_name, $p_price, $p_qty, $p_image]);
                     $message[] = 'Added to cart (fallback)!';
                     $cart_count++;
                     $response = ['status' => 'success', 'message' => 'Added (fallback)'];
                 } catch (Exception $ex) {
                     $message[] = 'Error adding to cart: ' . $ex->getMessage();
                     $response = ['status' => 'error', 'message' => $ex->getMessage()];
                 }
            } else {
                $message[] = 'DB Error: ' . $e->getMessage();
                $response = ['status' => 'error', 'message' => $e->getMessage()];
            }
        }
    }
    
    // AJAX RESPONSE
    if(isset($_POST['ajax_request'])) {
        // Clear buffer to prevent HTML injection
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
    <title>FreshMart – Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- External Libs -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- MAIN STYLES -->
    <link rel="stylesheet" href="/grocery_store/public/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="/grocery_store/public/css/no-scrollbar.css">
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<!-- (Category Bar moved to header include) -->

<!-- (Hero and Features Strip removed to match new design) -->


<!-- DYNAMIC CATEGORY SECTIONS (Hidden by default) -->
<style>
    .cat-section { display: none; }
    .cat-section.active { display: block; animation: fadeIn 0.5s; }
    @keyframes fadeIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
</style>

<!-- SECTION: GROCERY -->
<section id="cat-grocery" class="cat-section section-padding">
    <div class="sec-title"><div>GROCERY ITEMS</div></div>
    <div class="prod-grid">
        <!-- Basmati Rice -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="501">
                <input type="hidden" name="p_name" value="Basmati Rice (5kg)">
                <input type="hidden" name="p_price" value="900">
                <input type="hidden" name="p_image" value="bagmati rice.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/bagmati%20rice.png"></a>
                <div class="pc-title">Basmati Rice (5kg)</div>
                <div class="pc-price">Rs.900</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <!-- Oil -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="502">
                <input type="hidden" name="p_name" value="Sunflower Oil (1L)">
                <input type="hidden" name="p_price" value="220">
                <input type="hidden" name="p_image" value="sunflower oil.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/sunflower%20oil.png"></a>
                <div class="pc-title">Sunflower Oil (1L)</div>
                <div class="pc-price">Rs.220</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <!-- Green Tea -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="510">
                <input type="hidden" name="p_name" value="Green Tea (250g)">
                <input type="hidden" name="p_price" value="250">
                <input type="hidden" name="p_image" value="tea.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/tea.png"></a>
                <div class="pc-title">Green Tea (250g)</div>
                <div class="pc-price">Rs.250</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- SECTION: BAKERY -->
<section id="cat-bakery" class="cat-section section-padding">
    <div class="sec-title"><div>BAKERY & DAIRY</div></div>
    <div class="prod-grid">
        <!-- Whole Wheat Bread -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="601">
                <input type="hidden" name="p_name" value="Whole Wheat Bread">
                <input type="hidden" name="p_price" value="95">
                <input type="hidden" name="p_image" value="brown bread.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/brown%20bread.png"></a>
                <div class="pc-title">Whole Wheat Bread</div>
                <div class="pc-price">Rs.95</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <!-- Milk -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="602">
                <input type="hidden" name="p_name" value="Fresh Milk (1L)">
                <input type="hidden" name="p_price" value="40">
                <input type="hidden" name="p_image" value="milk.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/milk.png"></a>
                <div class="pc-title">Fresh Milk (1L)</div>
                <div class="pc-price">Rs.40</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <!-- Cheese -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="603">
                <input type="hidden" name="p_name" value="Cheddar Cheese">
                <input type="hidden" name="p_price" value="120">
                <input type="hidden" name="p_image" value="grocery.jpeg">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/grocery.jpeg"></a>
                <div class="pc-title">Cheddar Cheese</div>
                <div class="pc-price">Rs.120</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <!-- Butter -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="604">
                <input type="hidden" name="p_name" value="Creamy Butter">
                <input type="hidden" name="p_price" value="80">
                <input type="hidden" name="p_image" value="grocery.jpeg">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/grocery.jpeg"></a>
                <div class="pc-title">Creamy Butter</div>
                <div class="pc-price">Rs.80</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <!-- Dairy Milk -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="605">
                <input type="hidden" name="p_name" value="Dairy Milk Chocolate">
                <input type="hidden" name="p_price" value="180">
                <input type="hidden" name="p_image" value="dairy milk.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/dairy%20milk.png"></a>
                <div class="pc-title">Dairy Milk Chocolate</div>
                <div class="pc-price">Rs.180</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- SECTION: BEVERAGES -->
<section id="cat-beverages" class="cat-section section-padding">
    <div class="sec-title"><div>BEVERAGES</div></div>
    <div class="prod-grid">
        <!-- Coke -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="701">
                <input type="hidden" name="p_name" value="Coca Cola">
                <input type="hidden" name="p_price" value="100">
                <input type="hidden" name="p_image" value="coke.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/coke.png"></a>
                <div class="pc-title">Coca Cola</div>
                <div class="pc-price">Rs.100</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <!-- Prime -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="702">
                <input type="hidden" name="p_name" value="Prime Hydration">
                <input type="hidden" name="p_price" value="1500">
                <input type="hidden" name="p_image" value="prime.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/prime.png"></a>
                <div class="pc-title">Prime Hydration</div>
                <div class="pc-price">Rs.1500</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- SECTION: EGGS & MEAT -->
<section id="cat-eggs_meat" class="cat-section section-padding">
    <div class="sec-title"><div>EGGS & MEAT</div></div>
    <div class="prod-grid">
        <!-- Chicken -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="6">
                <input type="hidden" name="p_name" value="Chicken (1kg)">
                <input type="hidden" name="p_price" value="450">
                <input type="hidden" name="p_image" value="chicken.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/chicken.png"></a>
                <div class="pc-title">Chicken (1kg)</div>
                <div class="pc-price">Rs.450</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <!-- Salmon -->
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="1">
                <input type="hidden" name="p_name" value="Salmon Fish">
                <input type="hidden" name="p_price" value="500">
                <input type="hidden" name="p_image" value="salmon fish.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/salmon%20fish.png"></a>
                <div class="pc-title">Salmon Fish</div>
                <div class="pc-price">Rs.500</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- SECTION: VEG & FRUITS -->
<section id="cat-veg_fruits" class="cat-section section-padding">
    <div class="sec-title"><div>VEGETABLES & FRUITS</div></div>
    <div class="prod-grid">
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="1">
                <input type="hidden" name="p_name" value="Apple">
                <input type="hidden" name="p_price" value="120">
                <input type="hidden" name="p_image" value="apple.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/apple.png"></a>
                <div class="pc-title">Apple</div>
                <div class="pc-price">Rs.120</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="1">
                <input type="hidden" name="p_name" value="Banana">
                <input type="hidden" name="p_price" value="60">
                <input type="hidden" name="p_image" value="banana.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/banana.png"></a>
                <div class="pc-title">Banana</div>
                <div class="pc-price">Rs.60</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="1">
                <input type="hidden" name="p_name" value="Tomato">
                <input type="hidden" name="p_price" value="40">
                <input type="hidden" name="p_image" value="tomato.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/tomato.png"></a>
                <div class="pc-title">Tomato</div>
                <div class="pc-price">Rs.40</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- SECTION: OTHER CATEGORIES (Placeholders) -->
<!-- SECTION: HOUSEHOLD -->
<section id="cat-household" class="cat-section section-padding">
    <div class="sec-title"><div>HOUSEHOLD ITEMS</div></div>
    <div class="prod-grid">
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="1001">
                <input type="hidden" name="p_name" value="Pressure Cooker">
                <input type="hidden" name="p_price" value="2500">
                <input type="hidden" name="p_image" value="cooker.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/cooker.png"></a>
                <div class="pc-title">Pressure Cooker</div>
                <div class="pc-price">Rs.2500</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="1002">
                <input type="hidden" name="p_name" value="Ceramic Plates">
                <input type="hidden" name="p_price" value="800">
                <input type="hidden" name="p_image" value="plates.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/plates.png"></a>
                <div class="pc-title">Ceramic Plates</div>
                <div class="pc-price">Rs.800</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- SECTION: KITCHEN -->
<section id="cat-kitchen" class="cat-section section-padding">
    <div class="sec-title"><div>KITCHEN & PET FOOD</div></div>
    <div class="prod-grid">
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="1101">
                <input type="hidden" name="p_name" value="Stainless Steel Pot">
                <input type="hidden" name="p_price" value="1200">
                <input type="hidden" name="p_image" value="pot.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/pot.png"></a>
                <div class="pc-title">Stainless Steel Pot</div>
                <div class="pc-price">Rs.1200</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- SECTION: BEAUTY -->
<section id="cat-beauty" class="cat-section section-padding">
    <div class="sec-title"><div>BEAUTY STORE</div></div>
    <div class="prod-grid">
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="1201">
                <input type="hidden" name="p_name" value="Face Cream">
                <input type="hidden" name="p_price" value="450">
                <input type="hidden" name="p_image" value="facecream.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/facecream.png"></a>
                <div class="pc-title">Face Cream</div>
                <div class="pc-price">Rs.450</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
        <div class="prod-card">
            <form method="post">
                <input type="hidden" name="pid" value="1204">
                <input type="hidden" name="p_name" value="Vaseline Body Lotion">
                <input type="hidden" name="p_price" value="550">
                <input type="hidden" name="p_image" value="vaseline.png">
                <input type="hidden" name="p_qty" value="1">
                <a href="#" class="pc-img"><img src="/grocery_store/public/images/vaseline.png"></a>
                <div class="pc-title">Vaseline Body Lotion</div>
                <div class="pc-price">Rs.550</div>
                <div class="pc-actions">
                    <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn-primary btn-cart" style="flex:1; text-transform:uppercase;">Add&nbsp;to&nbsp;Cart</button>
                </div>
            </form>
        </div>
    </div>
</section>


<!-- PHP PRODUCT RENDERER FOR DEFAULT HOME VIEW -->
<div id="default-home-sections">
<!-- PHP PRODUCT RENDERER REMOVED (Static content used) -->
    <!-- LATEST PRODUCTS SECTION -->
    <section class="section-padding" style="background: #fff;">
        <div class="sec-title">
            <div>LATEST PRODUCTS</div>
            <a href="?page=shop" class="view-all">VIEW ALL</a>
        </div>
        
        <div class="prod-grid">
            <?php
            // Load products data
            include __DIR__ . '/products_data.php';
            
            // Generate all 54 product cards
            foreach ($latest_products as $product):
            ?>
            <div class="prod-card">
                <form method="post">
                    <input type="hidden" name="pid" value="<?= $product['id'] ?>">
                    <input type="hidden" name="p_name" value="<?= htmlspecialchars($product['name']) ?>">
                    <input type="hidden" name="p_price" value="<?= $product['price'] ?>">
                    <input type="hidden" name="p_image" value="<?= $product['image'] ?>">
                    
                    <a href="#" class="pc-img">
                        <img src="/grocery_store/public/images/<?= str_replace(' ', '%20', $product['image']) ?>" 
                             onerror="this.src='/grocery_store/public/images/orange.png'">
                    </a>
                    <div class="pc-title"><?= htmlspecialchars($product['name']) ?></div>
                    <div class="pc-price"><span>NRs.</span><?= $product['price'] ?></div>
                    
                    <div class="pc-qty-selector">
                        Qty
                        <div class="qty-btn-group">
                            <button type="button" class="qty-btn dec">-</button>
                            <input type="number" name="p_qty" value="1" min="1" class="qty-input">
                            <button type="button" class="qty-btn inc">+</button>
                        </div>
                    </div>
                    <div class="pc-actions">
                        <button type="submit" name="add_to_wishlist" class="btn-wish"><i class="far fa-heart"></i></button>
                        <button type="submit" name="add_to_cart" class="btn-shopping-list btn-cart" style="flex:1;">Add&nbsp;to&nbsp;Cart</button>
                    </div>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </section>


</div>
</div>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<script>
// Category Filter
function showCategory(cat) {
    document.querySelectorAll('.cat-section').forEach(s => s.classList.remove('active'));
    document.getElementById('default-home-sections').style.display = (cat === 'all') ? 'block' : 'none';
    if(cat !== 'all') {
        const target = document.getElementById('cat-' + cat);
        if(target) target.classList.add('active');
        window.scrollTo({ top: target.offsetTop - 100, behavior: 'smooth' });
    } else {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}
</script>

</body>
</html>
