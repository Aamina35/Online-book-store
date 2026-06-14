// ============================================================
// Online Book Store - Global Script
// ============================================================

// Detect base URL dynamically (works on any host, any subfolder depth)
const BASE_URL = (function () {
    const path = window.location.pathname;
    // If we're inside /admin/, go one level up
    if (path.indexOf('/admin/') !== -1) {
        return window.location.origin + path.substring(0, path.indexOf('/admin/') + 1);
    }
    // Otherwise use the directory of the current page
    return window.location.origin + path.substring(0, path.lastIndexOf('/') + 1);
})();

// PHP API base (always points to /php/ folder from site root)
const PHP_BASE = BASE_URL + 'php/';
const IMG_BASE = BASE_URL + 'uploads/';

// ---- TOAST ----
function showToast(message, type = 'success') {
    const toast = $('#toast');
    toast.text(message).removeClass('success error').addClass(type).addClass('show');
    setTimeout(() => toast.removeClass('show'), 3000);
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]));
}

function renderLoadError(target, message = 'Could not load data. Please check your database connection.') {
    $(target).html(
        `<div class="load-error">
            <i class="fas fa-triangle-exclamation"></i>
            <span>${escapeHtml(message)}</span>
        </div>`
    );
}

function renderSiteFooter() {
    const footer = $('.site-footer');
    if (!footer.length) return;

    footer.html(`
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col footer-brand">
                    <h3>Online<span>Book Store</span></h3>
                    <p>Your one-stop destination for discovering, buying, and enjoying all kinds of books.</p>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="${BASE_URL}index.html">Home</a></li>
                        <li><a href="${BASE_URL}products.html">Browse Books</a></li>
                        <li><a href="${BASE_URL}contact.html">Contact Us</a></li>
                        <li><a href="${BASE_URL}cart.html">Cart</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Account</h4>
                    <ul>
                        <li><a href="${BASE_URL}user_login.html">Log In</a></li>
                        <li><a href="${BASE_URL}user_login.html">Sign Up</a></li>
                        <li><a href="${BASE_URL}cart.html">My Cart</a></li>
                        <li><a href="${BASE_URL}admin/login.html">Admin Login</a></li>
                    </ul>
                </div>
                <div class="footer-col footer-contact">
                    <h4>Contact</h4>
                    <p><i class="fas fa-envelope"></i> info@onlinebookstore.com</p>
                    <p><i class="fas fa-phone"></i> +91 98765 43210</p>
                    <p><i class="fas fa-map-marker-alt"></i> Mumbai, Maharashtra</p>
                </div>
            </div>
            <div class="footer-bottom"><p>&copy; 2025 Online Book Store. All rights reserved.</p></div>
        </div>
    `);
}

$(renderSiteFooter);

// ---- USER NAV ----
function updateUserNav() {
    $('#user-nav').html(`<a href="${BASE_URL}user_login.html" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</a>`);

    $.get(PHP_BASE + 'user_status.php', function (res) {
        if (res.logged_in) {
            $('#user-nav').html(
                `<span class="user-greeting"><i class="fas fa-user"></i> ${escapeHtml(res.user_name)}</span>
                 <a href="#" class="btn-logout" id="logout-btn">Logout</a>`
            );
            $('#logout-btn').on('click', function (e) {
                e.preventDefault();
                $.post(PHP_BASE + 'logout.php', function () {
                    window.location.reload();
                }, 'json');
            });
        } else {
            $('#user-nav').html(`<a href="${BASE_URL}user_login.html" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</a>`);
        }
    }, 'json').fail(function () {
        $('#user-nav').html(`<a href="${BASE_URL}user_login.html" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</a>`);
    });
}

// ---- CART COUNT ----
function updateCartCount() {
    $.get(PHP_BASE + 'get_cart.php', function (res) {
        if (res.success) $('#cart-count').text(res.cart_count);
    }, 'json').fail(function () {
        $('#cart-count').text('0');
    });
}

// ---- BUILD PRODUCT CARD ----
function buildProductCard(p) {
    const title = escapeHtml(p.title);
    const author = escapeHtml(p.author || '');
    const categoryName = escapeHtml(p.category_name || '');
    const image = escapeHtml(p.image || '');
    const discount  = p.discount > 0 ? `<span class="product-badge">${p.discount}% OFF</span>` : '';
    const featured  = p.featured ? `<span class="product-badge featured" style="top:35px;">Featured</span>` : '';
    const origPrice = p.original_price > 0
        ? `<span class="price-original">&#8377;${p.original_price.toFixed(2)}</span>
           ${p.discount > 0 ? `<span class="price-discount">${p.discount}% off</span>` : ''}` : '';

    return `
    <div class="product-card">
        <div class="product-img">
            <img src="${IMG_BASE}${image}" alt="${title}">
            ${discount}${featured}
        </div>
        <div class="product-info">
            <div class="product-category">${categoryName}</div>
            <div class="product-title">${title}</div>
            <div class="product-author">by ${author}</div>
            <div class="product-price">
                <span class="price-current">&#8377;${p.price.toFixed(2)}</span>
                ${origPrice}
            </div>
            <div class="product-actions">
                <button class="btn-cart" data-id="${p.id}">
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </button>
                <button class="btn-wishlist"><i class="fas fa-heart"></i></button>
            </div>
        </div>
    </div>`;
}

// ---- ADD TO CART ----
$(document).on('click', '.btn-cart', function () {
    const btn = $(this);
    const productId = btn.data('id');
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

    $.ajax({
        url: PHP_BASE + 'add_to_cart.php',
        method: 'POST',
        data: { product_id: productId, quantity: 1 },
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                $('#cart-count').text(res.cart_count);
                showToast('Added to cart!', 'success');
                btn.html('<i class="fas fa-check"></i> Added');
                setTimeout(() => btn.prop('disabled', false).html('<i class="fas fa-cart-plus"></i> Add to Cart'), 2000);
            } else {
                showToast(res.message || 'Error adding to cart', 'error');
                btn.prop('disabled', false).html('<i class="fas fa-cart-plus"></i> Add to Cart');
            }
        },
        error: function () {
            showToast('Something went wrong', 'error');
            btn.prop('disabled', false).html('<i class="fas fa-cart-plus"></i> Add to Cart');
        }
    });
});

// ---- CART: QTY BUTTONS ----
$(document).on('click', '.qty-btn', function () {
    const action = $(this).data('action');
    const cartId = $(this).data('id');
    const input  = $(this).siblings('.qty-input');
    let qty = parseInt(input.val());
    if (action === 'plus') qty++;
    else if (action === 'minus' && qty > 1) qty--;
    input.val(qty);
    cartUpdate(cartId, qty);
});

$(document).on('change', '.qty-input', function () {
    const cartId = $(this).data('id');
    let qty = parseInt($(this).val());
    if (qty < 1) { qty = 1; $(this).val(1); }
    cartUpdate(cartId, qty);
});

function cartUpdate(cartId, qty) {
    $.ajax({
        url: PHP_BASE + 'update_cart.php',
        method: 'POST',
        data: { cart_id: cartId, quantity: qty },
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                $('#cart-count').text(res.cart_count);
                $(`[data-item-total="${cartId}"]`).html('&#8377;' + parseFloat(res.item_total).toFixed(2));
                refreshCartTotals(res.subtotal);
            } else {
                showToast(res.message || 'Could not update cart', 'error');
                if (typeof loadCart === 'function') loadCart();
            }
        },
        error: function () {
            showToast('Could not update cart', 'error');
            if (typeof loadCart === 'function') loadCart();
        }
    });
}

// ---- CART: REMOVE ----
$(document).on('click', '.remove-btn', function () {
    if (!confirm('Remove this item?')) return;
    const cartId = $(this).data('id');
    const row    = $(this).closest('tr');

    $.ajax({
        url: PHP_BASE + 'remove_from_cart.php',
        method: 'POST',
        data: { cart_id: cartId },
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                row.fadeOut(300, function () { $(this).remove(); });
                $('#cart-count').text(res.cart_count);
                refreshCartTotals(res.subtotal);
                showToast('Item removed', 'success');
                if (res.cart_count === 0) setTimeout(() => location.reload(), 500);
            }
        }
    });
});

function refreshCartTotals(subtotal) {
    const tax   = (subtotal * 0.05).toFixed(2);
    const total = (subtotal * 1.05).toFixed(2);
    $('#cart-subtotal').html('&#8377;' + parseFloat(subtotal).toFixed(2));
    $('#cart-tax').html('&#8377;' + tax);
    $('#cart-total').html('&#8377;' + total);
}
