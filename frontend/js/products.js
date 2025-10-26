// Products page specific functionality
document.addEventListener('DOMContentLoaded', function() {
    initializeProductsPage();
});

function initializeProductsPage() {
    initializeProductSearch();
    initializeCategoryFilter();
    initializeSorting();
    initializeProductAnimations();
}

function initializeProductSearch() {
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        let searchTimeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                filterProducts();
            }, 300);
        });
        
        // Add clear button functionality
        const searchBox = searchInput.parentElement;
        const clearButton = document.createElement('button');
        clearButton.innerHTML = '<i class="fas fa-times"></i>';
        clearButton.className = 'search-clear';
        clearButton.style.cssText = `
            position: absolute;
            right: '1rem';
            top: '50%';
            transform: 'translateY(-50%)';
            background: 'none';
            border: 'none';
            color: 'var(--text-light)';
            cursor: 'pointer';
            display: 'none';
        `;
        
        clearButton.addEventListener('click', function() {
            searchInput.value = '';
            filterProducts();
            this.style.display = 'none';
        });
        
        searchBox.appendChild(clearButton);
        
        searchInput.addEventListener('input', function() {
            clearButton.style.display = this.value ? 'block' : 'none';
        });
    }
}

function initializeCategoryFilter() {
    const categoryFilter = document.getElementById('category-filter');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', filterProducts);
    }
}

function initializeSorting() {
    const sortBy = document.getElementById('sort-by');
    if (sortBy) {
        sortBy.addEventListener('change', sortProducts);
    }
}

function initializeProductAnimations() {
    // Add hover effects to product cards
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
            this.style.boxShadow = '0 20px 40px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = 'var(--shadow)';
        });
        
        // Add click animation
        card.addEventListener('click', function(e) {
            if (!e.target.closest('.add-to-cart')) {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            }
        });
    });
}

function filterProducts() {
    const searchTerm = document.getElementById('search-input').value.toLowerCase();
    const category = document.getElementById('category-filter').value.toLowerCase();
    const productCards = document.querySelectorAll('.product-card');
    let visibleCount = 0;
    
    productCards.forEach(card => {
        const productName = card.getAttribute('data-name');
        const productCategory = card.getAttribute('data-category');
        
        const matchesSearch = productName.includes(searchTerm);
        const matchesCategory = !category || productCategory === category;
        
        if (matchesSearch && matchesCategory) {
            card.style.display = 'block';
            card.style.animation = 'fadeInUp 0.5s ease-out';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show no results message if no products match
    showNoResultsMessage(visibleCount === 0);
}

function showNoResultsMessage(show) {
    let noResults = document.getElementById('no-results-message');
    
    if (show && !noResults) {
        noResults = document.createElement('div');
        noResults.id = 'no-results-message';
        noResults.className = 'no-results';
        noResults.innerHTML = `
            <i class="fas fa-search"></i>
            <h3>No products found</h3>
            <p>Try adjusting your search or filter criteria</p>
            <button onclick="clearFilters()" class="cta-button secondary">
                Clear Filters
            </button>
        `;
        noResults.style.cssText = `
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
        `;
        
        const productsGrid = document.getElementById('products-grid');
        if (productsGrid) {
            productsGrid.parentNode.insertBefore(noResults, productsGrid.nextSibling);
        }
    } else if (!show && noResults) {
        noResults.remove();
    }
}

function clearFilters() {
    const searchInput = document.getElementById('search-input');
    const categoryFilter = document.getElementById('category-filter');
    const sortBy = document.getElementById('sort-by');
    
    if (searchInput) searchInput.value = '';
    if (categoryFilter) categoryFilter.value = '';
    if (sortBy) sortBy.value = 'name';
    
    filterProducts();
    
    // Hide clear button
    const clearButton = document.querySelector('.search-clear');
    if (clearButton) {
        clearButton.style.display = 'none';
    }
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
    
    // Reappend sorted products with animation
    products.forEach((product, index) => {
        setTimeout(() => {
            grid.appendChild(product);
            product.style.animation = 'fadeInUp 0.5s ease-out';
        }, index * 100);
    });
}

// Enhanced add to cart with animation
const originalAddToCart = window.addToCart;
window.addToCart = async function(productId) {
    // Find the button that was clicked
    const button = document.querySelector(`[data-product-id="${productId}"]`);
    
    if (button) {
        // Add click animation
        button.style.transform = 'scale(0.9)';
        button.innerHTML = '<i class="fas fa-check"></i> Added!';
        button.disabled = true;
        
        setTimeout(() => {
            button.style.transform = '';
            button.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Cart';
            button.disabled = false;
        }, 1000);
    }
    
    // Call original function
    await originalAddToCart(productId);
};

// Infinite scroll functionality (optional)
function initializeInfiniteScroll() {
    let isLoading = false;
    let page = 1;
    
    window.addEventListener('scroll', async () => {
        if (isLoading) return;
        
        const { scrollTop, scrollHeight, clientHeight } = document.documentElement;
        
        if (scrollTop + clientHeight >= scrollHeight - 100) {
            isLoading = true;
            await loadMoreProducts(++page);
            isLoading = false;
        }
    });
}

async function loadMoreProducts(page) {
    // This would typically call an API endpoint with pagination
    // For now, we'll just simulate loading more products
    console.log(`Loading page ${page}...`);
    
    // Show loading indicator
    const loadingIndicator = document.createElement('div');
    loadingIndicator.className = 'loading-indicator';
    loadingIndicator.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading more products...';
    loadingIndicator.style.cssText = `
        text-align: center;
        padding: 2rem;
        color: var(--text-light);
    `;
    
    const grid = document.getElementById('products-grid');
    grid.appendChild(loadingIndicator);
    
    // Simulate API call
    await new Promise(resolve => setTimeout(resolve, 1000));
    
    // Remove loading indicator
    loadingIndicator.remove();
    
    // In a real implementation, you would append new products here
}