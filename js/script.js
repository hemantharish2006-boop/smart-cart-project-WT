/**
 * SmartCart JS Functionality
 * Includes: Form Validation, Smart Suggestions, and UI Enhancements
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Form Validation
    const authForm = document.querySelector('.auth-form');
    if (authForm) {
        authForm.addEventListener('submit', (e) => {
            let isValid = true;
            const inputs = authForm.querySelectorAll('input[required]');
            
            inputs.forEach(input => {
                const errorDisplay = input.nextElementSibling;
                if (errorDisplay && errorDisplay.classList.contains('error-message')) {
                    errorDisplay.textContent = '';
                }

                if (!input.value.trim()) {
                    isValid = false;
                    showInputError(input, 'This field is required');
                } else if (input.type === 'email' && !validateEmail(input.value)) {
                    isValid = false;
                    showInputError(input, 'Please enter a valid email');
                } else if (input.type === 'password' && input.value.length < 6) {
                    isValid = false;
                    showInputError(input, 'Password must be at least 6 characters');
                }
            });

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    // 2. Smart Product Suggestions (AI-like logic)
    // This logic mimics an AI by recommending items based on category or name
    const recommendationEngine = {
        'Electronics': ['Logitech MX Master 3S', 'Keychron K2 V2', 'Sony WH-1000XM5'],
        'Fashion': ['Nike Air Max 270', 'Hydro Flask 32oz'],
        'MacBook Pro M2': ['Samsung 32" 4K Monitor', 'Logitech MX Master 3S'],
        'iPhone 15 Pro': ['Sony WH-1000XM5', 'Hydro Flask 32oz']
    };

    window.showSmartSuggestions = function(productName, category) {
        const suggestionBox = document.getElementById('smart-suggestions');
        if (!suggestionBox) return;

        let suggestions = recommendationEngine[productName] || recommendationEngine[category] || [];
        
        if (suggestions.length > 0) {
            const html = suggestions.map(name => `
                <div class="suggestion-item">
                    <span>${name}</span>
                    <a href="products.php?search=${encodeURIComponent(name)}" class="btn btn-outline btn-sm">View</a>
                </div>
            `).join('');
            
            suggestionBox.innerHTML = `
                <div class="ai-suggestion-card">
                    <p><strong>✨ SmartCart AI suggests:</strong> Since you liked ${productName}, you might also need:</p>
                    <div class="suggestion-list">${html}</div>
                </div>
            `;
            suggestionBox.classList.remove('hidden');
        }
    };

    // 3. Toast Notifications
    window.showToast = function(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;

        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };

    // Helper: Validate Email
    function validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // Helper: Show Error
    function showInputError(input, message) {
        const errorDisplay = input.nextElementSibling;
        if (errorDisplay && errorDisplay.classList.contains('error-message')) {
            errorDisplay.textContent = message;
        } else {
            const err = document.createElement('div');
            err.className = 'error-message';
            err.textContent = message;
            input.after(err);
        }
        input.style.borderColor = 'var(--danger)';
    }
});
