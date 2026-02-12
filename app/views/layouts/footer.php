
<footer class="custom-footer">
    <div class="ft-grid">
        <div class="ft-col">
            <h3>FreshMart</h3>
            <p style="color:#666;line-height:1.6; font-size: 1.4rem;">Your trusted online grocery store delivering fresh products to your doorstep with the best prices and quality service.</p>
        </div>
        <div class="ft-col">
            <h3>Contact Info</h3>
            <a href="#"><i class="fas fa-phone"></i> +123-456-7890</a>
            <a href="#"><i class="fas fa-envelope"></i> shaikhanas@gmail.com</a>
            <a href="#"><i class="fas fa-map-marker-alt"></i> Mumbai, India - 400104</a>
        </div>
        <div class="ft-col">
            <h3>Quick Links</h3>
            <a href="index.php?page=home">Home</a>
            <a href="index.php?page=shop">Shop</a>
            <a href="index.php?page=about">About</a>
            <a href="index.php?page=contact">Contact</a>
        </div>
        <div class="ft-col">
            <h3>Newsletter</h3>
            <p style="color:#666;margin-bottom:15px; font-size: 1.4rem;">Subscribe for latest updates</p>
            <input type="email" placeholder="Email" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:4px;margin-bottom:10px; font-size: 1.4rem;">
            <button style="background:var(--brand-red);color:white;border:none;padding:10px 20px;border-radius:4px;cursor:pointer; font-size: 1.4rem;">Subscribe</button>
        </div>
    </div>
    <div class="ft-bottom">Created by FreshMart | All rights reserved</div>
</footer>


<div class="side-cart-overlay" onclick="toggleSideCart()"></div>
<div class="side-cart" id="sideCart">
    <div class="sc-header">
        <div>
            <h5><i class="fas fa-list-alt"></i> My Shopping List</h5>
            <small style="color:#666; font-size:12px;">Items in your session</small>
        </div>
        <button class="close-sc" onclick="toggleSideCart()">&times;</button>
    </div>
    
    <div class="sc-body" id="scBody">
        <div class="sc-empty-msg" style="text-align:center;color:#999;margin-top:50px;">
            <i class="fas fa-shopping-basket" style="font-size:40px;margin-bottom:15px;opacity:0.3;"></i><br>Your list is empty. Add items!
        </div>
    </div>
    
    <div class="sc-footer">
        <div class="sc-total">
            <span>Total Estimated</span>
            <span id="scTotal">NRs. 0</span>
        </div>
        <a href="index.php?page=checkout" class="sc-checkout-btn">
            <i class="fas fa-truck"></i> Place order for this list
        </a>
    </div>
</div>

<style>

.side-cart-overlay {
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.5); z-index: 2000; opacity: 0; visibility: hidden;
    transition: 0.3s;
}
.side-cart-overlay.active { opacity: 1; visibility: visible; }

.side-cart {
    position: fixed; top: 0; right: -450px; width: 400px; height: 100%;
    background: #FFFCF0; 
    z-index: 2001; transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: -10px 0 40px rgba(0,0,0,0.15);
    display: flex; flex-direction: column;
    border-left: 1px solid #e0e0e0;
}
.side-cart.active { right: 0; }

.sc-header {
    padding: 25px 20px;
    background: #FFF9E6; 
    border-bottom: 2px dashed #dcdcdc;
    display: flex; justify-content: space-between; align-items: flex-start;
}
.sc-header h5 { margin: 0; font-weight: 800; color: #333; font-size: 18px; }
.close-sc { background: none; border: none; font-size: 28px; line-height: 1; color: #888; cursor: pointer; }

.sc-body {
    flex: 1; overflow-y: auto; padding: 15px;
    background: #FFFCF0;
}

.sc-item {
    background: #fff; 
    border: 1px solid #eee;
    border-radius: 8px; 
    padding: 12px;
    display: flex; 
    align-items: flex-start; 
    gap: 15px; 
    margin-bottom: 12px;
    position: relative;
    box-shadow: 0 2px 5px rgba(0,0,0,0.02);
}
.sc-thumb { width: 70px; height: 70px; object-fit: contain; border-radius: 4px; background: #fff; padding: 5px; border: 1px solid #f0f0f0; }
.sc-details { flex: 1; }
.sc-title { font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #333; line-height: 1.4; }
.sc-price-row { display: flex; justify-content: space-between; align-items: center; margin-top: 8px; }
.sc-price { font-weight: 800; color: #333; font-size: 15px; }

.sc-qty-box {
    display: flex; align-items: center; background: #f8f9fa; border: 1px solid #ddd; border-radius: 4px;
}
.sc-qty-btn { width: 24px; height: 24px; border: none; background: none; cursor: pointer; font-weight: 700; color: #555; }
.sc-qty-val { width: 30px; text-align: center; font-size: 13px; font-weight: 600; border: none; background: transparent; }

.sc-remove { 
    position: absolute; top: 8px; right: 10px; color: #ccc; cursor: pointer; font-size: 14px;
}
.sc-remove:hover { color: #e74c3c; }

.sc-footer {
    padding: 20px; background: #FFF9E6; border-top: 2px dashed #dcdcdc;
}
.sc-total {
    display: flex; justify-content: space-between; font-weight: 800; font-size: 18px; margin-bottom: 15px; color: #333;
}
.sc-checkout-btn {
    display: flex; align-items: center; justify-content: center; gap: 10px;
    width: 100%; padding: 16px; 
    background: var(--brand-red);
    color: white; text-align: center; border-radius: 6px; font-weight: 700;
    transition: 0.2s;
    box-shadow: 0 4px 15px rgba(160, 18, 57, 0.3);
    font-size: 1.5rem;
}
.sc-checkout-btn:hover { background: var(--brand-hover); color: white; transform: translateY(-2px); }

@media(max-width: 600px) {
    .side-cart { width: 100%; right: -100%; }
}
</style>

<?php

$side_cart_data = [];
if(isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $get_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
    $get_cart->execute([$uid]);
    while($row = $get_cart->fetch(PDO::FETCH_ASSOC)) {
        // Try to figure out image path
        $img = $row['image'];
        $path = $img;
        if(strpos($img, 'http') !== 0 && strpos($img, '/') !== 0) {
    
            $img_raw = urldecode($img);
            $static_imgs = ['apple.png', 'banana.png', 'orange.png', 'strawberry.png', 'watermelon.png', 'green grapes.png', 'blue grapes.png', 'lichi.png', 'tomato.png', 'Capsicum.png', 'carrot.png', 'cabbage.png', 'broccoli.png', 'cauliflower.png', 'red papper.png', 'bagmati rice.png', 'brown bread.png', 'tea.png', 'sunflower oil.png', 'chicken.png', 'chicken leg pieces.png', 'beaf steak.png', 'salmon fish.png', 'oily fishes.png', 'semon fish.png', 'coke.png', 'fanta.png', 'prime.png', 'dairy milk.png', 'mango juice.png', 'milk.png', 'facecream.png', 'facewash.png', 'joy cream.png', 'moistuzer.png', 'vaseline.png', 'cooker.png', 'plates.png', 'pot.png', 'spoon.png', 'grocery.jpeg'];
            if(in_array($img_raw, $static_imgs)) {
                $path = '/grocery_store/public/images/' . str_replace(' ', '%20', $img_raw);
            } else {
                $path = '/grocery_store/uploaded_img/' . str_replace(' ', '%20', $img_raw);
            }
        }
        $side_cart_data[] = [
            'title' => $row['name'],
            'price' => (int)$row['price'],
            'qty' => (int)$row['quantity'],
            'img' => $path
        ];
    }
}
?>

<script src="/grocery_store/public/js/script.js"></script>
<script src="/grocery_store/public/js/cart-wishlist.js"></script>
<script>
// Toggle Side Cart
function toggleSideCart() {
    const cart = document.getElementById('sideCart');
    const overlay = document.querySelector('.side-cart-overlay');
    if(cart && overlay) {
        cart.classList.toggle('active');
        overlay.classList.toggle('active');
    }
}

// Side Cart State (Initialized with DB items)
let demoCartItems = <?= json_encode($side_cart_data); ?>;

// Run initial render
document.addEventListener('DOMContentLoaded', () => {
    renderSideCart();
});

function addToSideCart(title, price, img) {
    // Check if item already exists in demo list to update qty or add new
    const existing = demoCartItems.find(item => item.title === title);
    if(existing) {
        existing.qty += 1;
    } else {
        demoCartItems.push({title, price, img, qty: 1});
    }
    renderSideCart();
}

function renderSideCart() {
    const body = document.getElementById('scBody');
    if(!body) return;
    
    body.innerHTML = '';
    
    if(demoCartItems.length === 0) {
        body.innerHTML = '<div class="sc-empty-msg" style="text-align:center;color:#999;margin-top:50px;"><i class="fas fa-shopping-basket" style="font-size:40px;margin-bottom:15px;opacity:0.3;"></i><br>Your list is empty. Add items!</div>';
        const scTotal = document.getElementById('scTotal');
        if(scTotal) scTotal.innerText = 'NRs. 0';
        return;
    }
    
    let total = 0;
    
    demoCartItems.forEach((item, index) => {
        total += (item.price * item.qty);
        body.innerHTML += `
            <div class="sc-item">
                <i class="fas fa-times sc-remove" onclick="removeSideItem(${index})"></i>
                <img src="${item.img}" onerror="this.src='/grocery_store/public/images/orange.png'" class="sc-thumb">
                <div class="sc-details">
                    <div class="sc-title">${item.title}</div>
                    <div class="sc-price-row">
                        <div class="sc-price">NRs. ${item.price}</div>
                        <div class="sc-qty-box">
                            <button class="sc-qty-btn" onclick="updateSideQty(${index}, -1)">-</button>
                            <input type="text" value="${item.qty}" class="sc-qty-val" readonly>
                            <button class="sc-qty-btn" onclick="updateSideQty(${index}, 1)">+</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    const scTotal = document.getElementById('scTotal');
    if(scTotal) scTotal.innerText = 'NRs. ' + total.toLocaleString();
}

function removeSideItem(index) {
    demoCartItems.splice(index, 1);
    renderSideCart();
}

function updateSideQty(index, change) {
    if(demoCartItems[index].qty + change > 0) {
        demoCartItems[index].qty += change;
        renderSideCart();
    }
}


    document.addEventListener('click', function(e) {
        const target = e.target;
        
       
        if (target.closest('.qty-btn')) {
            const btn = target.closest('.qty-btn');
            const input = btn.parentElement.querySelector('.qty-input');
            if (input) {
                let val = parseInt(input.value) || 1;
                if (btn.classList.contains('inc')) {
                    val++;
                } else if (btn.classList.contains('dec') && val > 1) {
                    val--;
                }
                input.value = val;
            }
            return; 
        }

        
    if ((target.closest('.btn-add') || target.closest('.btn-cart') || target.closest('.btn-primary')) && !target.disabled) {
        const btn = target.closest('.btn-add') || target.closest('.btn-cart') || target.closest('.btn-primary');
        
        // Exclude qty buttons or search buttons or wishlist buttons
        if(btn.classList.contains('qty-btn') || btn.classList.contains('btn-wish') || btn.classList.contains('btn-wishlist') || btn.name === 'search_btn' || btn.classList.contains('btn-wish')) return;
        if(btn.type !== 'submit' && !btn.classList.contains('btn-cart') && !btn.classList.contains('btn-add')) return;

        const form = btn.closest('form');
        if(!form) return;
        
        
        if(!btn.name?.includes('cart') && !btn.classList.contains('btn-cart') && !btn.classList.contains('btn-add')) return;

        e.preventDefault();

       
        const originalHTML = btn.innerHTML;
        const originalBg = btn.style.background; 
        const originalColor = btn.style.color;

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
        
       
        let title = 'Product';
        let price = 0;
        let img = '';

        const titleInput = form.querySelector('input[name="p_name"]');
        if(titleInput) title = titleInput.value;
        else if(form.querySelector('.pc-title')) title = form.querySelector('.pc-title').innerText;
        else if(form.querySelector('.name')) title = form.querySelector('.name').innerText;

        const priceInput = form.querySelector('input[name="p_price"]');
        if(priceInput) price = parseInt(priceInput.value);
        else if(form.querySelector('.pc-price')) price = parseInt(form.querySelector('.pc-price').innerText.replace(/[^0-9]/g, ''));
        else if(form.querySelector('.price')) price = parseInt(form.querySelector('.price').innerText.replace(/[^0-9]/g, ''));

        const imgTag = form.querySelector('img');
        if(imgTag) {
            img = imgTag.src;
        } else {
            const imgInput = form.querySelector('input[name="p_image"]');
            if(imgInput) {
                 let src = imgInput.value;
                 if(!src.includes('/')) img = '/grocery_store/public/images/' + src;
                 else img = src;
            }
        }
        
        if(typeof handleAddToCart !== 'function') {
            console.error('handleAddToCart is missing.');
            btn.disabled = false;
            btn.innerHTML = originalHTML;
            return;
        }

        handleAddToCart(form)
            .then(data => {
                if(data.status === 'success') {
                    btn.innerHTML = '<i class="fas fa-check"></i> Added!';
                    btn.style.background = "#27ae60";
                    btn.style.color = "white";
                    
                    addToSideCart(title, price, img);
                    
                    if(typeof updateCartCount === 'function') updateCartCount(1);
                    if(typeof showNotification === 'function') showNotification('Added to cart!', 'success');

                 
                    const cart = document.getElementById('sideCart');
                    if(cart && !cart.classList.contains('active')) {
                        toggleSideCart();
                    }
                } else {
                    if(typeof showNotification === 'function') showNotification(data.message, data.status === 'info' ? 'info' : 'error');
                    
                    btn.innerHTML = originalHTML;
                    btn.style.background = originalBg;
                    btn.style.color = originalColor;
                }
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.style.background = originalBg;
                    btn.style.color = originalColor;
                    btn.disabled = false;
                }, 2000);
            })
            .catch(err => {
                console.error(err);
                if(typeof showNotification === 'function') showNotification('Failed to add to cart', 'error');
                btn.innerHTML = originalHTML;
                btn.style.background = originalBg;
                btn.style.color = originalColor;
                btn.disabled = false;
            });
    }

  
    if ((target.closest('.btn-wish') || target.closest('.btn-wishlist')) && !target.disabled) {
        const btn = target.closest('.btn-wish') || target.closest('.btn-wishlist');
        const form = btn.closest('form');
        if(!form || btn.classList.contains('added')) return;
        
        e.preventDefault();
        btn.disabled = true;
        const icon = btn.querySelector('i');
        
        if(typeof handleAddToWishlist !== 'function') {
             btn.disabled = false;
             return;
        }
        
        handleAddToWishlist(form)
            .then(data => {
                if(data.status === 'success') {
                    btn.classList.add('added');
                    if(icon) {
                        icon.classList.remove('far');
                        icon.classList.add('fas'); 
                        icon.style.animation = 'heartBeat 0.3s';
                    }
                    if(typeof updateWishlistCount === 'function') updateWishlistCount(1);
                    if(typeof showNotification === 'function') showNotification('Added to wishlist! ❤️', 'success');
                } else {
                    if(typeof showNotification === 'function') showNotification(data.message, data.status === 'info' ? 'info' : 'error');
                }
                btn.disabled = false;
            })
            .catch(err => {
                showNotification('Failed to add to wishlist', 'error');
                btn.disabled = false;
            });
    }
});
</script>
