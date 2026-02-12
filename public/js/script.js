let navbar = document.querySelector('.header .flex .navbar');

if (document.querySelector('#menu-btn')) {
    document.querySelector('#menu-btn').onclick = () => {
        navbar.classList.toggle('active');
        profile.classList.remove('active');
    }
}

let profile = document.querySelector('.header .flex .profile');

if (document.querySelector('#user-btn')) {
    document.querySelector('#user-btn').onclick = () => {
        profile.classList.toggle('active');
        navbar.classList.remove('active');
    }
}

window.onscroll = () => {
    if (profile) profile.classList.remove('active');
    if (navbar) navbar.classList.remove('active');
}

// ================= TOAST SYSTEM =================
window.showToast = function (title, message, type = 'success') {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = 'toast';
    if (type === 'error') toast.style.borderLeftColor = 'var(--red)';

    let icon = 'fa-check-circle';
    if (type === 'error') icon = 'fa-exclamation-circle';
    if (type === 'info') icon = 'fa-info-circle';

    toast.innerHTML = `
        <div class="toast-icon" ${type === 'error' ? 'style="background:#fff0f0;color:var(--red);"' : ''}><i class="fas ${icon}"></i></div>
        <div class="toast-content">
            <div class="toast-title">${title}</div>
            <div class="toast-msg">${message}</div>
        </div>
        <i class="fas fa-times toast-close" onclick="this.parentElement.classList.add('removing'); setTimeout(() => this.parentElement.remove(), 500);"></i>
        <div class="toast-progress"><div class="toast-progress-bar" ${type === 'error' ? 'style="background:var(--red);"' : ''}></div></div>
    `;

    container.appendChild(toast);

    // Auto remove
    setTimeout(() => {
        if (toast.parentElement) {
            toast.classList.add('removing');
            setTimeout(() => toast.remove(), 500);
        }
    }, 6000);
};

window.showOrderSuccessModal = function (number) {
    const modalHtml = `
        <div class="order-modal-overlay active" id="orderModalOverlay">
            <div class="order-modal">
                <i class="fas fa-times close-x" onclick="closeOrderModal()"></i>
                <div class="order-modal-content">
                    We have received your order.<br>
                    We will call you shortly on <b>${number}</b> to confirm the order.
                </div>
                <button class="order-modal-btn" onclick="closeOrderModal()">Okay!</button>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modalHtml);
};

window.closeOrderModal = function () {
    const modal = document.getElementById('orderModalOverlay');
    if (modal) modal.remove();
};
