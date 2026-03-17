/**
 * main.js — Olivia Wilson Art Gallery
 * Cart AJAX, toast notifications, gallery filters, form validation
 */

/* ── Toast Notification ── */
function showToast(message, type = 'success') {
    let toast = document.getElementById('globalToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'globalToast';
        toast.className = 'toast';
        document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.className = `toast ${type}`;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

/* ── Mobile Menu Toggle ── */
function toggleMenu() {
    const nav = document.getElementById('mobileNav');
    if (nav) nav.classList.toggle('open');
}

/* ── Add to Cart via AJAX ── */
function addToCart(paintingId, buttonEl) {
    fetch('cart_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=add&painting_id=${paintingId}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast(data.message || 'Added to cart!', 'success');
            if (buttonEl) {
                buttonEl.textContent = '✓ ADDED';
                buttonEl.classList.add('added');
                setTimeout(() => {
                    buttonEl.textContent = 'ADD TO CART';
                    buttonEl.classList.remove('added');
                }, 2000);
            }
            // Update cart badge count
            const badge = document.querySelector('.cart-badge');
            if (badge) {
                badge.textContent = parseInt(badge.textContent || 0) + 1;
            } else {
                const cartIcon = document.querySelector('.cart-icon');
                if (cartIcon) {
                    const span = document.createElement('span');
                    span.className = 'cart-badge';
                    span.textContent = '1';
                    cartIcon.appendChild(span);
                }
            }
        } else {
            showToast(data.message || 'Please login to add to cart.', 'error');
            if (data.redirect) setTimeout(() => window.location.href = data.redirect, 1500);
        }
    })
    .catch(() => showToast('Something went wrong. Try again.', 'error'));
}

/* ── Remove from Cart via AJAX ── */
function removeFromCart(cartId, rowEl) {
    fetch('cart_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=remove&cart_id=${cartId}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (rowEl) {
                rowEl.style.opacity = '0';
                rowEl.style.transition = 'opacity 0.3s';
                setTimeout(() => {
                    rowEl.remove();
                    updateCartTotal();
                }, 300);
            }
            showToast('Item removed.', 'success');
        } else {
            showToast('Could not remove item.', 'error');
        }
    });
}

/* ── Recalculate Cart Total in DOM ── */
function updateCartTotal() {
    const rows = document.querySelectorAll('.cart-price-cell');
    let total = 0;
    rows.forEach(cell => total += parseFloat(cell.dataset.price || 0));
    const totalEl = document.getElementById('cartTotal');
    if (totalEl) totalEl.textContent = '$' + total.toFixed(2);
    const emptyMsg = document.getElementById('emptyCartMsg');
    if (emptyMsg && rows.length === 0) emptyMsg.style.display = 'block';
}

/* ── Gallery Filter by Category ── */
document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.painting-card[data-category]');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const cat = btn.dataset.category;
            cards.forEach(card => {
                if (cat === 'all' || card.dataset.category === cat) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});

/* ── Image Upload Preview ── */
function previewImage(input) {
    const preview = document.getElementById('imgPreviewContainer');
    if (!preview) return;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

/* ── Login Form Validation ── */
function validateLoginForm() {
    let valid = true;
    const username = document.getElementById('username');
    const password = document.getElementById('password');

    if (username && username.value.trim() === '') {
        showFieldError('usernameError', 'Username is required.');
        valid = false;
    }
    if (password && password.value.length < 4) {
        showFieldError('passwordError', 'Password must be at least 4 characters.');
        valid = false;
    }
    return valid;
}

/* ── Register Form Validation ── */
function validateRegisterForm() {
    let valid = true;
    const username = document.getElementById('reg_username');
    const email    = document.getElementById('reg_email');
    const password = document.getElementById('reg_password');
    const confirm  = document.getElementById('reg_confirm');

    clearErrors();

    if (username && username.value.trim().length < 3) {
        showFieldError('regUsernameError', 'Username must be at least 3 characters.');
        valid = false;
    }
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        showFieldError('regEmailError', 'Please enter a valid email.');
        valid = false;
    }
    if (password && password.value.length < 6) {
        showFieldError('regPasswordError', 'Password must be at least 6 characters.');
        valid = false;
    }
    if (confirm && password && confirm.value !== password.value) {
        showFieldError('regConfirmError', 'Passwords do not match.');
        valid = false;
    }
    return valid;
}

/* ── Upload Form Validation ── */
function validateUploadForm() {
    let valid = true;
    clearErrors();

    const title = document.getElementById('title');
    const price = document.getElementById('price');
    const image = document.getElementById('imageInput');

    if (title && title.value.trim() === '') {
        showFieldError('titleError', 'Title is required.');
        valid = false;
    }
    if (price && (isNaN(price.value) || parseFloat(price.value) <= 0)) {
        showFieldError('priceError', 'Enter a valid price.');
        valid = false;
    }
    if (image && image.files.length === 0) {
        showFieldError('imageError', 'Please select an image.');
        valid = false;
    }
    return valid;
}

/* ── Contact Form Validation ── */
function validateContactForm() {
    let valid = true;
    clearErrors();

    const name    = document.getElementById('contact_name');
    const email   = document.getElementById('contact_email');
    const message = document.getElementById('contact_message');

    if (name && name.value.trim() === '') {
        showFieldError('nameError', 'Name is required.');
        valid = false;
    }
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        showFieldError('emailError', 'Enter a valid email.');
        valid = false;
    }
    if (message && message.value.trim().length < 10) {
        showFieldError('messageError', 'Message must be at least 10 characters.');
        valid = false;
    }
    return valid;
}

/* ── Auth Tab Switcher ── */
function switchTab(tab) {
    document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.auth-form-panel').forEach(p => p.style.display = 'none');
    document.getElementById(`tab-${tab}`).classList.add('active');
    document.getElementById(`panel-${tab}`).style.display = 'block';
}

/* Check URL param to open register tab */
document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('tab') === 'register') switchTab('register');
});

/* ── Helpers ── */
function showFieldError(id, message) {
    const el = document.getElementById(id);
    if (el) { el.textContent = message; el.style.display = 'block'; }
}
function clearErrors() {
    document.querySelectorAll('.error-text').forEach(e => e.style.display = 'none');
}
