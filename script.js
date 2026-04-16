// ============================================
// AUTHENTICATION PAGE - UI IMPROVEMENTS
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Toggle Password Visibility
    const togglePasswordBtns = document.querySelectorAll('.toggle-password');
    
    togglePasswordBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    });
    
    // 2. Real-time Email Validation
    const emailInput = document.getElementById('email');
    const validationIcon = document.querySelector('.input-validation');
    
    if (emailInput && validationIcon) {
        emailInput.addEventListener('input', function() {
            const email = this.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (emailRegex.test(email)) {
                validationIcon.style.display = 'flex';
                this.style.borderColor = '#10b981';
            } else {
                validationIcon.style.display = 'none';
                this.style.borderColor = '#e5e7eb';
            }
        });
    }
    
    // 3. Form Submission Loading State
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.querySelector('.btn-submit');
    
    if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', function(e) {
            // Add loading state
            submitBtn.classList.add('loading');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner"></i> Connexion en cours...';
            
            // Store original content to restore if needed
            submitBtn.dataset.originalText = originalText;
            
            // Note: Form will submit normally, loading state shows while processing
            // If there's an error (page reloads with error), the loading state will be reset
        });
    }
    
    // 4. Remove loading state on page load (if error occurred)
    if (submitBtn && submitBtn.classList.contains('loading')) {
        submitBtn.classList.remove('loading');
        if (submitBtn.dataset.originalText) {
            submitBtn.innerHTML = submitBtn.dataset.originalText;
        }
    }
    
    // 5. "Remember Me" functionality (store email)
    const rememberCheckbox = document.getElementById('remember');
    const emailField = document.getElementById('email');
    
    if (rememberCheckbox && emailField) {
        // Check if email was saved
        const savedEmail = localStorage.getItem('savedEmail');
        if (savedEmail) {
            emailField.value = savedEmail;
            rememberCheckbox.checked = true;
        }
        
        // Save email when form is submitted with remember me checked
        loginForm.addEventListener('submit', function() {
            if (rememberCheckbox.checked && emailField.value) {
                localStorage.setItem('savedEmail', emailField.value);
            } else {
                localStorage.removeItem('savedEmail');
            }
        });
    }
    
    // 6. Smooth input focus effects
    const inputs = document.querySelectorAll('.input-wrapper input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.01)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
    
    // 7. Prevent multiple form submissions
    let formSubmitted = false;
    loginForm.addEventListener('submit', function(e) {
        if (formSubmitted) {
            e.preventDefault();
            return false;
        }
        formSubmitted = true;
        
        // Reset after 5 seconds (in case of error)
        setTimeout(() => {
            formSubmitted = false;
        }, 5000);
    });
    
    // 8. Add animation to alert messages
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.style.display = 'none';
                }
            }, 500);
        }, 5000);
    });
    
    // 9. Input floating label effect (optional enhancement)
    const formGroups = document.querySelectorAll('.form-group');
    formGroups.forEach(group => {
        const input = group.querySelector('input');
        const label = group.querySelector('label');
        
        if (input && label && input.value) {
            label.classList.add('filled');
        }
        
        if (input) {
            input.addEventListener('focus', () => {
                label.classList.add('focused');
            });
            
            input.addEventListener('blur', () => {
                label.classList.remove('focused');
                if (input.value) {
                    label.classList.add('filled');
                } else {
                    label.classList.remove('filled');
                }
            });
        }
    });
    
    // 10. Keyboard navigation enhancement
    document.addEventListener('keydown', function(e) {
        // Press Enter on any input triggers form submit
        if (e.key === 'Enter' && !e.target.matches('.btn-submit')) {
            const activeElement = document.activeElement;
            if (activeElement && (activeElement.type === 'email' || activeElement.type === 'password')) {
                e.preventDefault();
                submitBtn.click();
            }
        }
    });
    
    console.log('Login page UI enhancements loaded successfully');
});
// ============================================
// REGISTER PAGE - SPECIFIC VALIDATIONS
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    
    // Get form elements
    const registerForm = document.getElementById('registerForm');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const phoneInput = document.getElementById('phone');
    const termsCheckbox = document.getElementById('terms');
    const submitBtn = document.getElementById('submitBtn');
    
    // Password strength meter elements
    const strengthBar = document.querySelector('.strength-bar');
    const strengthText = document.querySelector('.strength-text');
    
    // Function to validate name
    function validateName() {
        if (!nameInput) return true;
        const name = nameInput.value.trim();
        const isValid = name.length >= 2;
        
        if (isValid) {
            nameInput.classList.remove('invalid');
            nameInput.classList.add('valid');
        } else {
            nameInput.classList.remove('valid');
            if (name.length > 0) nameInput.classList.add('invalid');
        }
        
        return isValid;
    }
    
    // Function to validate email
    function validateEmail() {
        if (!emailInput) return true;
        const email = emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const isValid = emailRegex.test(email);
        
        const validationIcon = emailInput.parentElement.querySelector('.input-validation');
        
        if (isValid) {
            emailInput.classList.remove('invalid');
            emailInput.classList.add('valid');
            if (validationIcon) validationIcon.style.display = 'flex';
        } else {
            emailInput.classList.remove('valid');
            if (email.length > 0) emailInput.classList.add('invalid');
            if (validationIcon) validationIcon.style.display = 'none';
        }
        
        return isValid;
    }
    
    // Function to check password strength
    function checkPasswordStrength(password) {
        let strength = 0;
        
        if (password.length >= 6) strength++;
        if (password.length >= 10) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        let strengthLevel = 'weak';
        let strengthPercent = 33;
        
        if (strength >= 4) {
            strengthLevel = 'strong';
            strengthPercent = 100;
        } else if (strength >= 2) {
            strengthLevel = 'medium';
            strengthPercent = 66;
        }
        
        return { level: strengthLevel, percent: strengthPercent };
    }
    
    // Update password strength meter
    function updateStrengthMeter() {
        if (!passwordInput || !strengthBar || !strengthText) return;
        
        const password = passwordInput.value;
        
        if (password.length === 0) {
            strengthBar.style.width = '0%';
            strengthText.textContent = '';
            strengthBar.className = 'strength-bar';
            strengthText.className = 'strength-text';
            return;
        }
        
        const strength = checkPasswordStrength(password);
        
        strengthBar.style.width = strength.percent + '%';
        strengthBar.className = 'strength-bar ' + strength.level;
        strengthText.className = 'strength-text ' + strength.level;
        
        if (strength.level === 'weak') {
            strengthText.textContent = 'Mot de passe faible';
        } else if (strength.level === 'medium') {
            strengthText.textContent = 'Mot de passe moyen';
        } else {
            strengthText.textContent = 'Mot de passe fort';
        }
    }
    
    // Validate password match
    function validatePasswordMatch() {
        if (!passwordInput || !confirmPasswordInput) return true;
        
        const password = passwordInput.value;
        const confirm = confirmPasswordInput.value;
        const isValid = password === confirm && password.length > 0;
        
        const hint = document.getElementById('passwordMatchHint');
        
        if (confirm.length > 0) {
            if (isValid) {
                confirmPasswordInput.classList.remove('invalid');
                confirmPasswordInput.classList.add('valid');
                if (hint) {
                    hint.innerHTML = '<i class="fas fa-check-circle"></i> Les mots de passe correspondent';
                    hint.style.color = '#10b981';
                }
            } else {
                confirmPasswordInput.classList.remove('valid');
                confirmPasswordInput.classList.add('invalid');
                if (hint) {
                    hint.innerHTML = '<i class="fas fa-exclamation-circle"></i> Les mots de passe ne correspondent pas';
                    hint.style.color = '#dc2626';
                }
            }
        } else {
            confirmPasswordInput.classList.remove('invalid', 'valid');
            if (hint) hint.innerHTML = '';
        }
        
        return isValid;
    }
    
    // Validate phone (optional)
    function validatePhone() {
        if (!phoneInput) return true;
        const phone = phoneInput.value.trim();
        
        if (phone.length === 0) return true;
        
        // Tunisian phone number format (optional)
        const phoneRegex = /^(\+216)?[0-9]{8}$/;
        const isValid = phoneRegex.test(phone) || phone.length === 0;
        
        if (!isValid && phone.length > 0) {
            phoneInput.classList.add('invalid');
        } else {
            phoneInput.classList.remove('invalid');
            phoneInput.classList.add('valid');
        }
        
        return isValid;
    }
    
    // Validate terms
    function validateTerms() {
        if (!termsCheckbox) return true;
        const isValid = termsCheckbox.checked;
        
        const termsLabel = termsCheckbox.closest('.checkbox-label');
        if (!isValid) {
            termsLabel.style.border = '1px solid #dc2626';
            termsLabel.style.borderRadius = '8px';
            termsLabel.style.padding = '0.5rem';
        } else {
            termsLabel.style.border = 'none';
            termsLabel.style.padding = '0';
        }
        
        return isValid;
    }
    
    // Real-time validation events
    if (nameInput) {
        nameInput.addEventListener('input', validateName);
        nameInput.addEventListener('blur', validateName);
    }
    
    if (emailInput) {
        emailInput.addEventListener('input', validateEmail);
        emailInput.addEventListener('blur', validateEmail);
    }
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            updateStrengthMeter();
            validatePasswordMatch();
        });
    }
    
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', validatePasswordMatch);
        confirmPasswordInput.addEventListener('blur', validatePasswordMatch);
    }
    
    if (phoneInput) {
        phoneInput.addEventListener('input', validatePhone);
        phoneInput.addEventListener('blur', validatePhone);
    }
    
    if (termsCheckbox) {
        termsCheckbox.addEventListener('change', validateTerms);
    }
    
    // Form submission validation
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            // Validate all fields
            const isNameValid = validateName();
            const isEmailValid = validateEmail();
            const isPasswordValid = passwordInput ? passwordInput.value.length >= 6 : true;
            const isPasswordMatchValid = validatePasswordMatch();
            const isPhoneValid = validatePhone();
            const isTermsValid = validateTerms();
            
            let errorMessage = '';
            
            if (!isNameValid) {
                errorMessage = 'Veuillez entrer votre nom complet';
            } else if (!isEmailValid) {
                errorMessage = 'Veuillez entrer une adresse email valide';
            } else if (!isPasswordValid) {
                errorMessage = 'Le mot de passe doit contenir au moins 6 caractères';
            } else if (!isPasswordMatchValid) {
                errorMessage = 'Les mots de passe ne correspondent pas';
            } else if (!isTermsValid) {
                errorMessage = 'Vous devez accepter les conditions générales';
            }
            
            if (errorMessage) {
                e.preventDefault();
                
                // Show error message
                const existingAlert = document.querySelector('.alert-error');
                if (existingAlert) existingAlert.remove();
                
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-error';
                errorDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i><span>' + errorMessage + '</span>';
                
                const form = document.querySelector('.auth-form');
                form.insertBefore(errorDiv, form.firstChild);
                
                // Scroll to error
                errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                // Remove after 5 seconds
                setTimeout(() => errorDiv.remove(), 5000);
                
                return false;
            }
            
            // Add loading state
            if (submitBtn) {
                submitBtn.classList.add('loading');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner"></i> Création du compte...';
                submitBtn.dataset.originalText = originalText;
            }
        });
    }
    
    // Initialize strength meter on page load if password exists
    if (passwordInput && passwordInput.value) {
        updateStrengthMeter();
    }
    
    // Phone input formatting (Tunisian format)
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value.length > 8) value = value.slice(0, 8);
            
            if (value.length >= 2) {
                let formatted = '';
                for (let i = 0; i < value.length; i++) {
                    if (i === 2 || i === 5) formatted += ' ';
                    formatted += value[i];
                }
                this.value = formatted;
            }
        });
    }
    
    // Prevent double submission
    let formSubmitted = false;
    registerForm.addEventListener('submit', function(e) {
        if (formSubmitted) {
            e.preventDefault();
            return false;
        }
        formSubmitted = true;
        
        setTimeout(() => {
            formSubmitted = false;
        }, 10000);
    });
});
// ============================================
// MAIN SCRIPT - DBECH STORE
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    
    // Mobile menu toggle
    const mobileToggle = document.getElementById('mobileMenuToggle');
    const mobileNav = document.getElementById('mobileNav');
    
    if (mobileToggle && mobileNav) {
        mobileToggle.addEventListener('click', function() {
            mobileNav.classList.toggle('active');
            this.querySelector('i').classList.toggle('fa-bars');
            this.querySelector('i').classList.toggle('fa-times');
        });
    }
    
    // Search toggle
    const searchToggle = document.getElementById('searchToggle');
    const searchBar = document.getElementById('searchBar');
    
    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', function() {
            searchBar.classList.toggle('active');
        });
    }
    
    // Quick view functionality
    const quickViewBtns = document.querySelectorAll('.quick-view');
    quickViewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.id;
            window.location.href = `produit.php?id=${productId}`;
        });
    });
    
    // Add to cart from favorites
    const addToCartBtns = document.querySelectorAll('.btn-add-cart');
    addToCartBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.id;
            
            fetch('ajax_add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${productId}&quantite=1`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartCount(data.cart_count);
                    showNotification('Produit ajouté au panier !', 'success');
                }
            });
        });
    });
    
    // Update cart count in header
    function updateCartCount(count) {
        const cartBadge = document.getElementById('cartCount');
        if (cartBadge) {
            cartBadge.textContent = count;
        }
    }
    
    // Show notification
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);
        
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Price range filter
    const priceMin = document.getElementById('priceMin');
    const priceMax = document.getElementById('priceMax');
    const minPriceInput = document.getElementById('minPriceInput');
    const maxPriceInput = document.getElementById('maxPriceInput');
    const applyFilters = document.getElementById('applyFilters');
    
    if (priceMin && priceMax && minPriceInput && maxPriceInput) {
        function updatePriceInputs() {
            minPriceInput.value = priceMin.value;
            maxPriceInput.value = priceMax.value;
        }
        
        priceMin.addEventListener('input', function() {
            if (parseInt(this.value) > parseInt(priceMax.value)) {
                priceMax.value = this.value;
            }
            updatePriceInputs();
        });
        
        priceMax.addEventListener('input', function() {
            if (parseInt(this.value) < parseInt(priceMin.value)) {
                priceMin.value = this.value;
            }
            updatePriceInputs();
        });
        
        if (applyFilters) {
            applyFilters.addEventListener('click', function() {
                const url = new URL(window.location.href);
                url.searchParams.set('price_min', minPriceInput.value);
                url.searchParams.set('price_max', maxPriceInput.value);
                window.location.href = url.toString();
            });
        }
    }
    
    // Sort products
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', this.value);
            window.location.href = url.toString();
        });
    }
    
    // Close mobile nav when clicking outside
    document.addEventListener('click', function(event) {
        if (mobileNav && mobileNav.classList.contains('active')) {
            if (!mobileToggle.contains(event.target) && !mobileNav.contains(event.target)) {
                mobileNav.classList.remove('active');
                if (mobileToggle) {
                    mobileToggle.querySelector('i').classList.add('fa-bars');
                    mobileToggle.querySelector('i').classList.remove('fa-times');
                }
            }
        }
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });
    
    // Add hover effect to product cards
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s ease';
        });
    });
    
    console.log('Dbech Store - Site chargé avec succès !');
});

// Add notification styles dynamically
const notificationStyles = `
    .notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transform: translateX(400px);
        transition: transform 0.3s ease;
        z-index: 1000;
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .notification-success {
        border-left: 4px solid #10b981;
    }
    
    .notification-success i {
        color: #10b981;
    }
    
    .notification-error {
        border-left: 4px solid #ef4444;
    }
    
    .notification-error i {
        color: #ef4444;
    }
`;

const styleSheet = document.createElement('style');
styleSheet.textContent = notificationStyles;
document.head.appendChild(styleSheet);