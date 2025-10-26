// Contact page functionality
document.addEventListener('DOMContentLoaded', function() {
    initializeContactPage();
});

function initializeContactPage() {
    displayOrderSummary();
    initializeContactForm();
    initializeContactButtons();
    initializeFormAnimations();
}

function displayOrderSummary() {
    const pendingOrder = JSON.parse(localStorage.getItem('pendingOrder')) || [];
    const orderItems = document.getElementById('order-items');
    const orderTotal = document.getElementById('order-total');
    
    if (orderItems && pendingOrder.length > 0) {
        const total = pendingOrder.reduce((sum, item) => sum + (parseFloat(item.price) * item.quantity), 0);
        
        orderItems.innerHTML = pendingOrder.map(item => `
            <div class="order-item">
                <div class="item-info">
                    <strong>${item.name}</strong>
                    <span>Qty: ${item.quantity}</span>
                </div>
                <div class="item-price">₹${(item.price * item.quantity).toFixed(2)}</div>
            </div>
        `).join('');
        
        if (orderTotal) {
            orderTotal.textContent = total.toFixed(2);
        }
    } else if (orderItems) {
        orderItems.innerHTML = `
            <div class="empty-order">
                <i class="fas fa-shopping-cart"></i>
                <p>No items in order</p>
                <a href="products.html" class="cta-button primary">
                    <i class="fas fa-shopping-bag"></i>
                    Browse Products
                </a>
            </div>
        `;
    }
}

function initializeContactForm() {
    const form = document.getElementById('contact-form');
    if (form) {
        form.addEventListener('submit', handleFormSubmission);
        
        // Add real-time validation
        const inputs = form.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', validateField);
            input.addEventListener('input', clearFieldError);
        });
    }
}

function initializeContactButtons() {
    const whatsappBtn = document.getElementById('whatsapp-btn');
    const callBtn = document.getElementById('call-btn');
    
    if (whatsappBtn) {
        whatsappBtn.addEventListener('click', sendWhatsAppMessage);
    }
    
    if (callBtn) {
        callBtn.addEventListener('click', makePhoneCall);
    }
}

function initializeFormAnimations() {
    // Add focus animations to form fields
    const formGroups = document.querySelectorAll('.form-group');
    
    formGroups.forEach(group => {
        const input = group.querySelector('input, textarea');
        const label = group.querySelector('label');
        
        if (input && label) {
            input.addEventListener('focus', function() {
                group.classList.add('focused');
                label.style.transform = 'translateY(-25px) scale(0.8)';
                label.style.color = 'var(--secondary-color)';
            });
            
            input.addEventListener('blur', function() {
                if (!this.value) {
                    group.classList.remove('focused');
                    label.style.transform = '';
                    label.style.color = '';
                }
            });
            
            // Initialize labels for pre-filled values
            if (input.value) {
                group.classList.add('focused');
                label.style.transform = 'translateY(-25px) scale(0.8)';
            }
        }
    });
}

function validateField(e) {
    const field = e.target;
    const value = field.value.trim();
    
    // Check if field exists before proceeding
    if (!field) return false;
    
    const formGroup = field.closest('.form-group');
    if (!formGroup) return false;
    
    // Remove existing error
    clearFieldError(e);
    
    // Required field validation
    if (field.hasAttribute('required') && !value) {
        showFieldError(formGroup, 'This field is required');
        return false;
    }
    
    // Email validation
    if (field.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            showFieldError(formGroup, 'Please enter a valid email address');
            return false;
        }
    }
    
    // Phone validation
    if (field.type === 'tel' && value) {
        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
        if (!phoneRegex.test(value.replace(/[\s\-\(\)]/g, ''))) {
            showFieldError(formGroup, 'Please enter a valid phone number');
            return false;
        }
    }
    
    return true;
}

function showFieldError(formGroup, message) {
    if (!formGroup) return;
    
    formGroup.classList.add('error');
    
    let errorElement = formGroup.querySelector('.error-message');
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'error-message';
        formGroup.appendChild(errorElement);
    }
    
    errorElement.textContent = message;
    errorElement.style.cssText = `
        color: var(--accent-color);
        font-size: 0.8rem;
        margin-top: 0.5rem;
        animation: shake 0.5s ease-in-out;
    `;
}

function clearFieldError(e) {
    // Check if event and target exist
    if (!e || !e.target) return;
    
    const field = e.target;
    const formGroup = field.closest ? field.closest('.form-group') : null;
    
    if (!formGroup) return;
    
    formGroup.classList.remove('error');
    const errorElement = formGroup.querySelector('.error-message');
    if (errorElement) {
        errorElement.remove();
    }
}

async function handleFormSubmission(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = getFormData();
    
    // Validate all fields
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        // Create a mock event for validation
        const mockEvent = { target: field };
        if (!validateField(mockEvent)) {
            isValid = false;
        }
    });
    
    if (!isValid) {
        showNotification('Please fix the errors in the form', 'error');
        return;
    }
    
    // Show loading state
    const submitBtn = form.querySelector('.submit-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
    submitBtn.disabled = true;
    
    try {
        const order = JSON.parse(localStorage.getItem('pendingOrder')) || [];
        
        const contactData = {
            ...formData,
            order_details: order,
            total_amount: order.reduce((sum, item) => sum + (parseFloat(item.price) * item.quantity), 0)
        };
        
        const response = await fetch('../backend/api/submit_contact.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(contactData)
        });
        
        const result = await response.json();
        
        if (response.ok) {
            showNotification('Thank you! We will contact you soon.', 'success');
            
            // Clear cart and pending order
            localStorage.removeItem('pendingOrder');
            localStorage.removeItem('cart');
            
            // Redirect to home page after delay
            setTimeout(() => {
                window.location.href = 'index.html';
            }, 2000);
        } else {
            throw new Error(result.message || 'Unable to submit form');
        }
    } catch (error) {
        console.error('Error submitting form:', error);
        showNotification('Error submitting form. Please try again.', 'error');
    } finally {
        // Restore button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
}

function sendWhatsAppMessage() {
    const formData = getFormData();
    if (!validateForm(formData)) return;
    
    const order = JSON.parse(localStorage.getItem('pendingOrder')) || [];
    const total = order.reduce((sum, item) => sum + (parseFloat(item.price) * item.quantity), 0);
    
    let message = `🛍️ *New Order Inquiry*%0A%0A`;
    message += `*Customer Information:*%0A`;
    message += `👤 Name: ${formData.name}%0A`;
    message += `📞 Phone: ${formData.phone}%0A`;
    message += `📧 Email: ${formData.email || 'Not provided'}%0A`;
    message += `%0A*Order Details:*%0A`;
    
    order.forEach(item => {
        message += `• ${item.name} (Qty: ${item.quantity}) - ₹${(item.price * item.quantity).toFixed(2)}%0A`;
    });
    
    message += `%0A*Order Total:* ₹${total.toFixed(2)}%0A%0A`;
    message += `*Additional Notes:*%0A${formData.message || 'No additional notes provided'}`;
    
    const phoneNumber = '919876543210'; // Replace with your WhatsApp number
    const url = `https://wa.me/${phoneNumber}?text=${message}`;
    
    // Open in new tab
    window.open(url, '_blank');
    
    // Track WhatsApp conversion
    trackConversion('whatsapp');
}

function makePhoneCall() {
    const phoneNumber = '919876543210'; // Replace with your phone number
    window.location.href = `tel:${phoneNumber}`;
    
    // Track call conversion
    trackConversion('phone');
}

function getFormData() {
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const messageInput = document.getElementById('message');
    
    return {
        name: nameInput ? nameInput.value.trim() : '',
        email: emailInput ? emailInput.value.trim() : '',
        phone: phoneInput ? phoneInput.value.trim() : '',
        message: messageInput ? messageInput.value.trim() : ''
    };
}

function validateForm(formData) {
    if (!formData.name.trim()) {
        showNotification('Please enter your name', 'error');
        const nameInput = document.getElementById('name');
        if (nameInput) nameInput.focus();
        return false;
    }
    
    if (!formData.phone.trim()) {
        showNotification('Please enter your phone number', 'error');
        const phoneInput = document.getElementById('phone');
        if (phoneInput) phoneInput.focus();
        return false;
    }
    
    return true;
}

function trackConversion(type) {
    // In a real implementation, you would send this to analytics
    console.log(`Conversion tracked: ${type}`);
    
    // Example: Send to Google Analytics
    if (typeof gtag !== 'undefined') {
        gtag('event', 'conversion', {
            'send_to': 'AW-YOUR_CONVERSION_ID',
            'event_category': 'Contact',
            'event_label': type
        });
    }
}

// Enhanced notification system
function showNotification(message, type = 'success') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-icon">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        </div>
        <div class="notification-content">
            <div class="notification-title">${type === 'success' ? 'Success' : 'Error'}</div>
            <div class="notification-message">${message}</div>
        </div>
        <button class="notification-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    // Add CSS for notification
    const notificationStyles = `
        .notification {
            position: fixed;
            top: 100px;
            right: 20px;
            background: white;
            color: var(--text-color);
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            z-index: 1002;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
            max-width: 400px;
            border-left: 4px solid ${type === 'success' ? '#27ae60' : '#e74c3c'};
        }
        .notification.show {
            transform: translateX(0);
        }
        .notification-icon {
            font-size: 1.5rem;
            color: ${type === 'success' ? '#27ae60' : '#e74c3c'};
        }
        .notification-content {
            flex: 1;
        }
        .notification-title {
            font-weight: bold;
            margin-bottom: 0.25rem;
        }
        .notification-close {
            background: none;
            border: none;
            color: #7f8c8d;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 50%;
            transition: background 0.3s ease;
        }
        .notification-close:hover {
            background: #f8f9fa;
        }
    `;
    
    // Add styles if not already added
    if (!document.querySelector('#notification-styles')) {
        const styleElement = document.createElement('style');
        styleElement.id = 'notification-styles';
        styleElement.textContent = notificationStyles;
        document.head.appendChild(styleElement);
    }
    
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 300);
    }, 5000);
}

// Input formatting
function formatPhoneNumber(input) {
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length > 0) {
                value = value.match(new RegExp('.{1,4}', 'g')).join(' ');
            }
            
            e.target.value = value;
        });
    }
}

// Initialize phone formatting
formatPhoneNumber();

// Safe query selector function
function $(selector) {
    return document.querySelector(selector);
}

function $$(selector) {
    return document.querySelectorAll(selector);
}

// Export functions for global access
window.validateField = validateField;
window.clearFieldError = clearFieldError;
window.showNotification = showNotification;