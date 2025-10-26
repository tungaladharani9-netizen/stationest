// Cart functionality
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function initializeCart() {
    updateCartUI();
    setupCartEventListeners();
}

function setupCartEventListeners() {
    // Cart icon click
    const cartIcon = document.getElementById('cart-icon');
    const closeCart = document.getElementById('close-cart');
    const checkoutBtn = document.getElementById('checkout-btn');
    
    if (cartIcon) {
        cartIcon.addEventListener('click', (e) => {
            e.preventDefault();
            toggleCart();
        });
    }
    
    if (closeCart) {
        closeCart.addEventListener('click', toggleCart);
    }
    
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', proceedToCheckout);
    }
    
    // Close cart when clicking outside
    document.addEventListener('click', (e) => {
        const cartSidebar = document.getElementById('cart-sidebar');
        const cartIcon = document.getElementById('cart-icon');
        
        if (cartSidebar && cartSidebar.classList.contains('active') && 
            !cartSidebar.contains(e.target) && 
            !cartIcon.contains(e.target)) {
            toggleCart();
        }
    });
}

function toggleCart() {
    const cartSidebar = document.getElementById('cart-sidebar');
    if (cartSidebar) {
        cartSidebar.classList.toggle('active');
        
        // Add overlay when cart is open
        if (cartSidebar.classList.contains('active')) {
            createCartOverlay();
        } else {
            removeCartOverlay();
        }
    }
}

function createCartOverlay() {
    const overlay = document.createElement('div');
    overlay.className = 'cart-overlay active';
    overlay.addEventListener('click', toggleCart);
    document.body.appendChild(overlay);
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function removeCartOverlay() {
    const overlay = document.querySelector('.cart-overlay');
    if (overlay) {
        overlay.remove();
    }
    
    // Restore body scroll
    document.body.style.overflow = '';
}

function addProductToCart(product) {
    const existingItem = cart.find(item => item.id === product.id);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            ...product,
            quantity: 1
        });
    }
    
    updateCart();
    
    // Show cart sidebar when adding first item
    if (cart.length === 1) {
        toggleCart();
    }
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    updateCart();
    
    // Show empty state if cart is empty
    if (cart.length === 0) {
        showEmptyCartState();
    }
}

function updateQuantity(productId, change) {
    const item = cart.find(item => item.id === productId);
    
    if (item) {
        item.quantity += change;
        
        if (item.quantity <= 0) {
            removeFromCart(productId);
        } else {
            updateCart();
        }
    }
}

function updateCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartUI();
}

function updateCartUI() {
    updateCartCount();
    renderCartItems();
    updateCartTotal();
}

function updateCartCount() {
    const cartCount = document.getElementById('cart-count');
    if (cartCount) {
        const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
        cartCount.textContent = totalItems;
        
        // Add animation to cart count when it changes
        if (totalItems > 0) {
            cartCount.classList.add('pulse');
            setTimeout(() => cartCount.classList.remove('pulse'), 600);
        }
    }
}

function renderCartItems() {
    const container = document.getElementById('cart-items');
    if (!container) return;
    
    if (cart.length === 0) {
        showEmptyCartState();
        return;
    }
    
    container.innerHTML = cart.map(item => `
        <div class="cart-item" data-product-id="${item.id}">
            <div class="cart-item-image">
                <i class="fas fa-${getProductIcon(item.category)}"></i>
            </div>
            <div class="cart-item-details">
                <div class="cart-item-name">${item.name}</div>
                <div class="cart-item-price">₹${item.price}</div>
                <div class="cart-item-quantity">
                    <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">
                        <i class="fas fa-minus"></i>
                    </button>
                    <span>${item.quantity}</span>
                    <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            <button class="remove-item" onclick="removeFromCart(${item.id})" aria-label="Remove item">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `).join('');
}

function showEmptyCartState() {
    const container = document.getElementById('cart-items');
    if (container) {
        container.innerHTML = `
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Your cart is empty</h3>
                <p>Add some beautiful stationery to get started!</p>
                <button class="cta-button primary" onclick="toggleCart()">
                    <i class="fas fa-shopping-bag"></i>
                    Continue Shopping
                </button>
            </div>
        `;
    }
    
    // Update total to 0
    const cartTotal = document.getElementById('cart-total');
    if (cartTotal) {
        cartTotal.textContent = '0';
    }
}

function updateCartTotal() {
    const total = cart.reduce((sum, item) => sum + (parseFloat(item.price) * item.quantity), 0);
    const cartTotal = document.getElementById('cart-total');
    
    if (cartTotal) {
        cartTotal.textContent = total.toFixed(2);
    }
}

function proceedToCheckout() {
    if (cart.length === 0) {
        showNotification('Your cart is empty! Add some items first.', 'error');
        return;
    }
    
    // Save cart for contact page
    localStorage.setItem('pendingOrder', JSON.stringify(cart));
    
    // Redirect to contact page
    window.location.href = 'contact.html';
}

// Make functions globally available
window.addProductToCart = addProductToCart;
window.removeFromCart = removeFromCart;
window.updateQuantity = updateQuantity;
window.toggleCart = toggleCart;