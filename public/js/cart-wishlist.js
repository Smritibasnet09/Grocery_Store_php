

// Add to Cart Handler
function handleAddToCart(form) {
    return new Promise((resolve, reject) => {
        const formData = new FormData(form);
        formData.append('add_to_cart', 'add_to_cart');
        formData.append('ajax_request', '1');

        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
            .then(response => {
                if (!response.ok) throw new Error("Network error");
                return response.text();
            })
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    resolve(data);
                } catch (e) {
                    console.error("Parse error:", text);
                    reject(new Error("Invalid response"));
                }
            })
            .catch(err => reject(err));
    });
}

// Add to Wishlist Handler
function handleAddToWishlist(form) {
    return new Promise((resolve, reject) => {
        const formData = new FormData(form);
        formData.append('add_to_wishlist', 'add_to_wishlist');
        formData.append('ajax_request', '1');

        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
            .then(response => {
                if (!response.ok) throw new Error("Network error");
                return response.text();
            })
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    resolve(data);
                } catch (e) {
                    console.error("Parse error:", text);
                    reject(new Error("Invalid response"));
                }
            })
            .catch(err => reject(err));
    });
}

// Update Header Cart Count
function updateCartCount(increment = 1) {
    const badge = document.querySelector('a[href*="page=cart"] .badge-count, .action-icon[href*="page=cart"] .badge-count');
    if (badge) {
        badge.innerText = parseInt(badge.innerText || '0') + increment;
    }
}

// Update Header Wishlist Count
function updateWishlistCount(increment = 1) {
    const badge = document.querySelector('a[href*="page=wishlist"] .badge-count');
    if (badge) {
        badge.innerText = parseInt(badge.innerText || '0') + increment;
    }
}

// Show Notification
function showNotification(message, type = 'info') {
    const existing = document.querySelector('.custom-notification');
    if (existing) existing.remove();

    const notif = document.createElement('div');
    notif.className = 'custom-notification';
    notif.textContent = message;
    notif.style.cssText = `
        position: fixed; top: 80px; right: 20px; z-index: 9999;
        background: ${type === 'success' ? '#27ae60' : type === 'error' ? '#e74c3c' : '#3498db'};
        color: white; padding: 15px 25px; border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        font-weight: 600; font-size: 14px;
        animation: slideIn 0.3s ease-out;
    `;

    document.body.appendChild(notif);

    setTimeout(() => {
        notif.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => notif.remove(), 300);
    }, 3000);
}

// Add animation styles
if (!document.getElementById('cart-wishlist-animations')) {
    const style = document.createElement('style');
    style.id = 'cart-wishlist-animations';
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(400px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(400px); opacity: 0; }
        }
        @keyframes heartBeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }
    `;
    document.head.appendChild(style);
}
