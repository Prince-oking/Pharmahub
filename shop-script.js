localStorage.removeItem('products');
function getProductsData() {
    const storedProducts = localStorage.getItem('products');
    if (storedProducts) {
        const products = JSON.parse(storedProducts);
        const hasOldUrls = products.some(p => p.image && p.image.includes('via.placeholder.com'));
        if (hasOldUrls) {
            localStorage.removeItem('products');
        } else {
            return products;
        }
    }
    if (typeof productsData !== 'undefined') {
        const productsWithStock = productsData.map(product => ({
            ...product,
            stock: product.stock || 100,
            featured: product.featured || false
        }));
        localStorage.setItem('products', JSON.stringify(productsWithStock));
        return productsWithStock;
    }
    return [];
}

let cart = CartUtils.getCart();

let currentFilter = 'all';

document.addEventListener('DOMContentLoaded', function() {
    checkLoginStatus();
    const products = getProductsData();
    displayProducts(products);
    updateCartCount();
    setupEventListeners();
});

function checkLoginStatus() {
    const isAdminLoggedIn = localStorage.getItem('isAdminLoggedIn');
    const isUserLoggedIn = localStorage.getItem('isUserLoggedIn');
    const adminEmail = localStorage.getItem('adminEmail');
    const userEmail = localStorage.getItem('userEmail');
    const userName = localStorage.getItem('userName');

    const loginBtnContainer = document.getElementById('loginBtnContainer');
    const profileDropdownContainer = document.getElementById('profileDropdownContainer');
    const profileUserName = document.getElementById('profileUserName');
    const dashboardLinkItem = document.getElementById('dashboardLinkItem');

    if (isAdminLoggedIn) {
        loginBtnContainer.classList.add('d-none');
        profileDropdownContainer.classList.remove('d-none');
        profileUserName.textContent = 'Admin';
        dashboardLinkItem.classList.remove('d-none');
    } else if (isUserLoggedIn) {
        loginBtnContainer.classList.add('d-none');
        profileDropdownContainer.classList.remove('d-none');
        profileUserName.textContent = userName || userEmail.split('@')[0];
        dashboardLinkItem.classList.add('d-none');
    } else {
        loginBtnContainer.classList.remove('d-none');
        profileDropdownContainer.classList.add('d-none');
    }
}

function setupEventListeners() {
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', handleSearch);
    
    const searchBtn = document.getElementById('searchBtn');
    searchBtn.addEventListener('click', handleSearch);

    const cartBtn = document.getElementById('cartBtn');
    const cartSidebar = document.getElementById('cartSidebar');
    const cartOverlay = document.getElementById('cartOverlay');
    const closeCart = document.getElementById('closeCart');

    cartBtn.addEventListener('click', openCart);
    closeCart.addEventListener('click', closeCartSidebar);
    cartOverlay.addEventListener('click', closeCartSidebar);

    document.getElementById('checkoutBtn').addEventListener('click', checkout);
    document.getElementById('clearCartBtn').addEventListener('click', clearCart);

    const loginBtn = document.getElementById('loginBtn');
    const loginSidebar = document.getElementById('loginSidebar');
    const loginOverlay = document.getElementById('loginOverlay');
    const closeLogin = document.getElementById('closeLogin');

    loginBtn.addEventListener('click', openLogin);
    closeLogin.addEventListener('click', closeLoginSidebar);
    loginOverlay.addEventListener('click', closeLoginSidebar);

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value.trim();
        const password = document.getElementById('loginPassword').value.trim();
        const submitBtn = this.querySelector('button[type="submit"]');
        
        const ADMIN_EMAIL = 'admin@gmail.com';
        const ADMIN_PASSWORD = 'admin123';

        if (email === ADMIN_EMAIL && password === ADMIN_PASSWORD) {
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Logging in...';
            submitBtn.disabled = true;

            setTimeout(() => {
                CartUtils.migrateGuestCart(email);
                localStorage.setItem('isAdminLoggedIn', 'true');
                localStorage.setItem('adminEmail', email);
                
                submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Success!';
                submitBtn.classList.add('btn-success');
                
                setTimeout(() => {
                    window.location.href = 'admin-dashboard.html';
                }, 500);
            }, 1000);
        } else {
            const users = JSON.parse(localStorage.getItem('users')) || [];
            const user = users.find(u => u.email === email);
            
            if (user && btoa(password) === user.password) {
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Logging in...';
                submitBtn.disabled = true;

                setTimeout(() => {
                    CartUtils.migrateGuestCart(email);
                    localStorage.setItem('isUserLoggedIn', 'true');
                    localStorage.setItem('userEmail', email);
                    localStorage.setItem('userName', user.name);
                    
                    submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Success!';
                    submitBtn.classList.add('btn-success');
                    
                    setTimeout(() => {
                        closeLoginSidebar();
                        checkLoginStatus();
                        showNotification('Welcome back, ' + user.name + '!');
                        window.location.reload();
                    }, 500);
                }, 1000);
            } else {
                showNotification('Invalid email or password');
                submitBtn.classList.add('shake-animation');
                setTimeout(() => submitBtn.classList.remove('shake-animation'), 500);
            }
        }
    });

    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to logout?')) {
                localStorage.removeItem('isAdminLoggedIn');
                localStorage.removeItem('isUserLoggedIn');
                localStorage.removeItem('adminEmail');
                localStorage.removeItem('userEmail');
                localStorage.removeItem('userName');
                window.location.reload();
            }
        });
    }
    const backToTopBtn = document.getElementById('backToTop');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            backToTopBtn.classList.add('show');
        } else {
            backToTopBtn.classList.remove('show');
        }
    });

    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

function displayProducts(products) {
    const container = document.getElementById('productsContainer');
    const noResults = document.getElementById('noResults');
    const productCount = document.getElementById('productCount');

    container.style.opacity = '0';
    
    setTimeout(() => {
        container.innerHTML = '';

        if (products.length === 0) {
            noResults.classList.remove('d-none');
            productCount.textContent = '0';
            container.style.opacity = '1';
            return;
        }

        noResults.classList.add('d-none');
        productCount.textContent = products.length;

        products.forEach((product, index) => {
            const productCard = createProductCard(product, index);
            container.appendChild(productCard);
        });

        container.style.opacity = '1';
    }, 200);
}

function createProductCard(product) {
    const col = document.createElement('div');
    col.className = 'col-lg-3 col-md-4 col-sm-6';
    
    col.innerHTML = `
        <div class="product-card">
            <div class="product-image">
                <img src="${product.image}" alt="${product.name}">
                <span class="product-badge">${product.category}</span>
            </div>
            <div class="product-body">
                <h5 class="product-title">${product.name}</h5>
                <p class="product-description">${product.description}</p>
                <div class="product-footer">
                    <div class="product-price">₱${product.price.toFixed(2)}</div>
                    <div class="product-actions">
                        <button class="btn-view-details" onclick="viewProduct(${product.id})" title="View Details">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn-add-cart" onclick="addToCart(${product.id})" title="Add to Cart">
                            <i class="bi bi-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;

    return col;
}

function filterByCategory(category) {
    currentFilter = category;
    
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.closest('.category-btn').classList.add('active');

    const products = getProductsData();
    
    let filteredProducts = category === 'all'
        ? products
        : products.filter(p => p.category === category);

    const searchTerm = document.getElementById('searchInput').value;
    if (searchTerm) {
        filteredProducts = filteredProducts.filter(p =>
            p.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
            p.description.toLowerCase().includes(searchTerm.toLowerCase())
        );
    }

    displayProducts(filteredProducts);
}

function handleSearch() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const products = getProductsData();
    
    let filteredProducts = currentFilter === 'all'
        ? products
        : products.filter(p => p.category === currentFilter);

    if (searchTerm) {
        filteredProducts = filteredProducts.filter(p =>
            p.name.toLowerCase().includes(searchTerm) ||
            p.description.toLowerCase().includes(searchTerm)
        );
    }

    displayProducts(filteredProducts);
}

function viewProduct(productId) {
    const products = getProductsData();
    const product = products.find(p => p.id === productId);
    if (!product) return;

    document.getElementById('modalProductName').textContent = product.name;
    document.getElementById('modalProductImage').src = product.image;
    document.getElementById('modalProductImage').alt = product.name;
    document.getElementById('modalProductCategory').textContent = product.category;
    document.getElementById('modalProductPrice').textContent = product.price.toFixed(2);
    document.getElementById('modalProductDescription').textContent = product.description;
    document.getElementById('modalQuantity').value = 1;
    document.getElementById('modalQuantity').dataset.productId = productId;

    const modal = new bootstrap.Modal(document.getElementById('productModal'));
    modal.show();
}

function increaseQuantity() {
    const input = document.getElementById('modalQuantity');
    input.value = parseInt(input.value) + 1;
}

function decreaseQuantity() {
    const input = document.getElementById('modalQuantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

function addToCart(productId) {
    const products = getProductsData();
    const product = products.find(p => p.id === productId);
    if (!product) return;

    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            ...product,
            quantity: 1
        });
    }

    CartUtils.saveCart(cart);
    updateCartCount();
    showNotification('Product added to cart!');
}

function addToCartFromModal() {
    const productId = parseInt(document.getElementById('modalQuantity').dataset.productId);
    const quantity = parseInt(document.getElementById('modalQuantity').value);
    
    const products = getProductsData();
    const product = products.find(p => p.id === productId);
    if (!product) return;

    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        cart.push({
            ...product,
            quantity: quantity
        });
    }

    CartUtils.saveCart(cart);
    updateCartCount();
    showNotification(`Added ${quantity} item(s) to cart!`);

    const modal = bootstrap.Modal.getInstance(document.getElementById('productModal'));
    modal.hide();
}

function openCart() {
    updateCartDisplay();
    document.getElementById('cartSidebar').classList.add('active');
    document.getElementById('cartOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCartSidebar() {
    document.getElementById('cartSidebar').classList.remove('active');
    document.getElementById('cartOverlay').classList.remove('active');
    document.body.style.overflow = '';
}

function updateCartDisplay() {
    cart = CartUtils.getCart(); 
    const cartBody = document.getElementById('cartBody');
    const cartTotal = document.getElementById('cartTotal');

    if (cart.length === 0) {
        cartBody.innerHTML = '<div class="empty-cart text-center py-5"><i class="bi bi-cart-x" style="font-size: 4rem; color: #ccc"></i><p class="mt-3 text-muted">Your cart is empty</p></div>';
        cartTotal.textContent = '$0.00';
    } else {
        cartBody.innerHTML = '';
        let total = 0;

        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;

            const cartItemHTML = `
                <div class="cart-item">
                    <img src="${item.image}" alt="${item.name}" class="cart-item-image">
                    <div class="cart-item-details">
                        <h6>${item.name}</h6>
                        <p class="cart-item-price mb-1">₱${item.price.toFixed(2)} x ${item.quantity}</p>
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <button class="btn btn-sm btn-outline-secondary" onclick="updateCartQuantity(${item.id}, -1)">-</button>
                            <span class="fw-bold">${item.quantity}</span>
                            <button class="btn btn-sm btn-outline-secondary" onclick="updateCartQuantity(${item.id}, 1)">+</button>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="cart-item-price fw-bold">₱${itemTotal.toFixed(2)}</div>
                        <button class="btn-remove-cart mt-2" onclick="removeFromCart(${item.id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            cartBody.insertAdjacentHTML('beforeend', cartItemHTML);
        });

        cartTotal.textContent = '₱' + total.toFixed(2);
    }
}

function updateCartQuantity(productId, change) {
    const item = cart.find(item => item.id === productId);
    if (!item) return;

    item.quantity += change;

    if (item.quantity <= 0) {
        removeFromCart(productId);
    } else {
        CartUtils.saveCart(cart);
        updateCartDisplay();
        updateCartCount();
    }
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    CartUtils.saveCart(cart);
    updateCartDisplay();
    updateCartCount();
    showNotification('Item removed from cart');
}

function clearCart() {
    if (cart.length > 0 && confirm('Are you sure you want to clear your cart?')) {
        CartUtils.clearCart();
        cart = [];
        updateCartDisplay();
        updateCartCount();
        showNotification('Cart cleared');
    }
}

function checkout() {
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }

    const isAdminLoggedIn = localStorage.getItem('isAdminLoggedIn');
    const isUserLoggedIn = localStorage.getItem('isUserLoggedIn');
    
    if (!isAdminLoggedIn && !isUserLoggedIn) {
        if (confirm("You need to login to proceed to checkout.\n\nWould you like to login now?")) {
            closeCartSidebar();
            setTimeout(() => {
                openLogin();
            }, 300);
        }
        return;
    }

    closeCartSidebar();
    showCheckoutModal();
}

function showCheckoutModal() {
    const checkoutItemsList = document.getElementById('checkoutItemsList');
    const checkoutTotal = document.getElementById('checkoutTotal');

    let total = 0;
    checkoutItemsList.innerHTML = cart.map(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        return `
            <tr>
                <td>${item.name}</td>
                <td>₱${item.price.toFixed(2)}</td>
                <td>${item.quantity}</td>
                <td>₱${itemTotal.toFixed(2)}</td>
            </tr>
        `;
    }).join('');
    
    checkoutTotal.textContent = `₱${total.toFixed(2)}`;

    const userName = localStorage.getItem('userName') || '';
    const userEmail = localStorage.getItem('userEmail') || localStorage.getItem('adminEmail') || '';
    
    document.getElementById('customerName').value = userName || 'Admin';
    document.getElementById('customerEmail').value = userEmail;
    document.getElementById('customerPhone').value = '';
    document.getElementById('deliveryAddress').value = '';
    document.getElementById('paymentMethod').value = '';
    document.getElementById('orderNotes').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('checkoutModal'));
    modal.show();
}

function confirmOrder() {
    const form = document.getElementById('checkoutForm');
    
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    

    const order = {
        id: 'ORD-' + Date.now(),
        customerName: document.getElementById('customerName').value,
        customerEmail: document.getElementById('customerEmail').value,
        customerPhone: document.getElementById('customerPhone').value,
        deliveryAddress: document.getElementById('deliveryAddress').value,
        paymentMethod: document.getElementById('paymentMethod').value,
        orderNotes: document.getElementById('orderNotes').value,
        items: cart.map(item => ({
            productId: item.id,
            productName: item.name,
            price: item.price,
            quantity: item.quantity,
            subtotal: item.price * item.quantity
        })),
        total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0),
        status: 'Pending',
        orderDate: new Date().toISOString(),
        updatedAt: new Date().toISOString()
    };
    
    let orders = JSON.parse(localStorage.getItem('orders')) || [];
    orders.push(order);
    localStorage.setItem('orders', JSON.stringify(orders));
    
    CartUtils.clearCart();
    cart = [];
    updateCartCount();
    
    const modal = bootstrap.Modal.getInstance(document.getElementById('checkoutModal'));
    modal.hide();
    
    showNotification('Order placed successfully! Order ID: ' + order.id);
    
    setTimeout(() => {
        alert(`Thank you for your order!\n\nOrder ID: ${order.id}\nTotal: ₱${order.total.toFixed(2)}\n\nYou will receive a confirmation email shortly.`);
    }, 500);
}

function updateCartCount() {
    cart = CartUtils.getCart(); 
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartCount = document.getElementById('cartCount');
    cartCount.textContent = totalItems;
    cartCount.style.display = totalItems > 0 ? 'inline-block' : 'none';
}

function saveCart() {
    CartUtils.saveCart(cart);
}

function openLogin() {
    document.getElementById('loginSidebar').classList.add('active');
    document.getElementById('loginOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLoginSidebar() {
    document.getElementById('loginSidebar').classList.remove('active');
    document.getElementById('loginOverlay').classList.remove('active');
    document.body.style.overflow = '';
}

function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'cart-notification';
    notification.innerHTML = `<i class="bi bi-check-circle me-2"></i>${message}`;
    document.body.appendChild(notification);

    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: -300px;
        background: linear-gradient(135deg, #00bfa6 0%, #01957e 100%);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 191, 166, 0.4);
        z-index: 2000;
        transition: right 0.4s ease;
        font-weight: 600;
        display: flex;
        align-items: center;
    `;

    setTimeout(() => {
        notification.style.right = '20px';
    }, 10);

    setTimeout(() => {
        notification.style.right = '-300px';
        setTimeout(() => notification.remove(), 400);
    }, 2500);
}

const products = getProductsData();
console.log('%cMoving Medicine Shop', 'color: #00bfa6; font-size: 20px; font-weight: bold;');
console.log('%cTotal Products:', 'color: #01957e; font-size: 14px;', products.length);
console.log('Categories:', [...new Set(products.map(p => p.category))].join(', '));