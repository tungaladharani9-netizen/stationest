// Main JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

async function initializeApp() {
    // Show loading screen
    showLoadingScreen();
    
    // Initialize all components
    initializeNavigation();
    initializeAnimations();
    initializeCart();
    
    // Load featured products on home page
    if (document.getElementById('featured-products-container')) {
        await loadFeaturedProducts();
    }
    
    // Load all products on products page
    if (document.getElementById('products-grid')) {
        await loadAllProducts();
        initializeProductFilters();
    }
    
    // Hide loading screen
    setTimeout(hideLoadingScreen, 1000);
}

function showLoadingScreen() {
    const loadingScreen = document.getElementById('loading-screen');
    if (loadingScreen) {
        loadingScreen.classList.remove('fade-out');
    }
}

function hideLoadingScreen() {
    const loadingScreen = document.getElementById('loading-screen');
    if (loadingScreen) {
        loadingScreen.classList.add('fade-out');
        setTimeout(() => {
            loadingScreen.style.display = 'none';
        }, 500);
    }
}

function initializeNavigation() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    const navLinks = document.querySelectorAll('.nav-link');
    const navbar = document.querySelector('.navbar');

    // Hamburger menu toggle
    if (hamburger) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }

    // Close mobile menu when clicking on links
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Active link highlighting
    const currentPage = window.location.pathname.split('/').pop();
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage || (currentPage === '' && linkPage === 'index.html')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

function initializeAnimations() {
    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
            }
        });
    }, observerOptions);

    // Observe elements for animation
    const animatedElements = document.querySelectorAll('.stagger-item, .feature-card, .product-card, .contact-info-card, .team-member');
    animatedElements.forEach(el => observer.observe(el));

    // Initialize floating animations
    initializeFloatingElements();
}

function initializeFloatingElements() {
    const floatingElements = document.querySelectorAll('.floating-pen');
    floatingElements.forEach((element, index) => {
        element.style.animationDelay = `${index * 1.5}s`;
    });
}

async function loadFeaturedProducts() {
    try {
        const response = await fetch('../backend/api/get_products.php?featured=true');
        const products = await response.json();
        
        const container = document.getElementById('featured-products-container');
        if (container && products.length > 0) {
            container.innerHTML = products.map((product, index) => `
                <div class="product-card stagger-item">
                    <div class="product-image">
                        <i class="fas fa-${getProductIcon(product.category)}"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-category">${product.category}</div>
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-description">${product.description}</p>
                        <div class="product-price">₹${product.price}</div>
                        <button class="add-to-cart" onclick="addToCart(${product.id})" data-product-id="${product.id}">
                            <i class="fas fa-cart-plus"></i>
                            Add to Cart
                        </button>
                    </div>
                </div>
            `).join('');
            
            // Trigger staggered animation
            setTimeout(() => {
                const items = container.querySelectorAll('.stagger-item');
                items.forEach(item => item.classList.add('animate'));
            }, 100);
        }
    } catch (error) {
        console.error('Error loading featured products:', error);
        showNotification('Error loading products. Please try again.', 'error');
    }
}

async function loadAllProducts() {
    try {
        const loadingElement = document.getElementById('loading-products');
        const gridElement = document.getElementById('products-grid');
        
        if (loadingElement) loadingElement.style.display = 'block';
        if (gridElement) gridElement.innerHTML = '';
        
        const response = await fetch('../backend/api/get_products.php');
        const products = await response.json();
        
        if (loadingElement) loadingElement.style.display = 'none';
        
        if (gridElement && products.length > 0) {
            gridElement.innerHTML = products.map((product, index) => `
                <div class="product-card stagger-item" data-category="${product.category.toLowerCase()}" data-name="${product.name.toLowerCase()}">
                    <div class="product-image">
                        <i class="fas fa-${getProductIcon(product.category)}"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-category">${product.category}</div>
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-description">${product.description}</p>
                        <div class="product-price">₹${product.price}</div>
                        <button class="add-to-cart" onclick="addToCart(${product.id})" data-product-id="${product.id}">
                            <i class="fas fa-cart-plus"></i>
                            Add to Cart
                        </button>
                    </div>
                </div>
            `).join('');
            
            // Trigger staggered animation
            setTimeout(() => {
                const items = gridElement.querySelectorAll('.stagger-item');
                items.forEach(item => item.classList.add('animate'));
            }, 100);
        } else if (gridElement) {
            gridElement.innerHTML = `
                <div class="empty-products">
                    <i class="fas fa-box-open"></i>
                    <h3>No products found</h3>
                    <p>Check back later for new arrivals!</p>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading products:', error);
        showNotification('Error loading products. Please try again.', 'error');
    }
}

function initializeProductFilters() {
    const searchInput = document.getElementById('search-input');
    const categoryFilter = document.getElementById('category-filter');
    const sortBy = document.getElementById('sort-by');
    
    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }
    
    if (categoryFilter) {
        categoryFilter.addEventListener('change', filterProducts);
    }
    
    if (sortBy) {
        sortBy.addEventListener('change', sortProducts);
    }
}

function filterProducts() {
    const searchTerm = document.getElementById('search-input').value.toLowerCase();
    const category = document.getElementById('category-filter').value.toLowerCase();
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        const productName = card.getAttribute('data-name');
        const productCategory = card.getAttribute('data-category');
        
        const matchesSearch = productName.includes(searchTerm);
        const matchesCategory = !category || productCategory === category;
        
        if (matchesSearch && matchesCategory) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

function sortProducts() {
    const sortBy = document.getElementById('sort-by').value;
    const grid = document.getElementById('products-grid');
    const products = Array.from(grid.getElementsByClassName('product-card'));
    
    products.sort((a, b) => {
        const priceA = parseFloat(a.querySelector('.product-price').textContent.replace('₹', ''));
        const priceB = parseFloat(b.querySelector('.product-price').textContent.replace('₹', ''));
        const nameA = a.querySelector('.product-name').textContent.toLowerCase();
        const nameB = b.querySelector('.product-name').textContent.toLowerCase();
        
        switch (sortBy) {
            case 'price-low':
                return priceA - priceB;
            case 'price-high':
                return priceB - priceA;
            case 'name':
            default:
                return nameA.localeCompare(nameB);
        }
    });
    
    // Reappend sorted products
    products.forEach(product => grid.appendChild(product));
}

function getProductIcon(category) {
    const icons = {
        'pens': 'pen',
        'notebooks': 'book',
        'ink': 'tint',
        'accessories': 'ruler'
    };
    return icons[category.toLowerCase()] || 'shopping-bag';
}

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => notification.classList.add('show'), 100);
    
    // Remove notification after 3 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Global function to add product to cart
async function addToCart(productId) {
    try {
        const response = await fetch(`../backend/api/get_products.php?id=${productId}`);
        const product = await response.json();
        
        if (product) {
            addProductToCart(product);
            showNotification(`${product.name} added to cart!`);
        }
    } catch (error) {
        console.error('Error adding product to cart:', error);
        showNotification('Error adding product to cart', 'error');
    }
}

// Initialize when page loads
window.addEventListener('load', initializeApp);