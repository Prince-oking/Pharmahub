const StorageUtils = {
    get(key, defaultValue = null) {
        try {
            const item = localStorage.getItem(key);
            return item ? JSON.parse(item) : defaultValue;
        } catch (error) {
            console.error(`Error getting ${key} from localStorage:`, error);
            return defaultValue;
        }
    },

    set(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (error) {
            console.error(`Error setting ${key} in localStorage:`, error);
            if (error.name === 'QuotaExceededError') {
                alert('Storage limit exceeded. Please clear some data.');
            }
            return false;
        }
    },

    remove(key) {
        try {
            localStorage.removeItem(key);
            return true;
        } catch (error) {
            console.error(`Error removing ${key} from localStorage:`, error);
            return false;
        }
    },

    clear() {
        try {
            localStorage.clear();
            return true;
        } catch (error) {
            console.error('Error clearing localStorage:', error);
            return false;
        }
    },

    isAvailable() {
        try {
            const test = '__storage_test__';
            localStorage.setItem(test, test);
            localStorage.removeItem(test);
            return true;
        } catch (error) {
            return false;
        }
    }
};

const CartUtils = {
    getCartKey() {
        const adminEmail = localStorage.getItem('adminEmail');
        const userEmail = localStorage.getItem('userEmail');
        
        if (adminEmail) {
            return `cart_${adminEmail}`;
        } else if (userEmail) {
            return `cart_${userEmail}`;
        }
        return 'cart_guest';
    },

    getCart() {
        const cartKey = this.getCartKey();
        return StorageUtils.get(cartKey, []);
    },

    saveCart(cart) {
        const cartKey = this.getCartKey();
        StorageUtils.set(cartKey, cart);
    },

    clearCart() {
        const cartKey = this.getCartKey();
        StorageUtils.set(cartKey, []);
    },

    migrateGuestCart(userEmail) {
        const guestCart = StorageUtils.get('cart_guest', []);
        if (guestCart.length > 0) {
            const userCartKey = `cart_${userEmail}`;
            const existingUserCart = StorageUtils.get(userCartKey, []);
            
            guestCart.forEach(guestItem => {
                const existing = existingUserCart.find(item => item.id === guestItem.id);
                if (existing) {
                    existing.quantity = (existing.quantity || 1) + (guestItem.quantity || 1);
                } else {
                    existingUserCart.push(guestItem);
                }
            });
            
            StorageUtils.set(userCartKey, existingUserCart);
            StorageUtils.set('cart_guest', []);
        }
    }
};

if (typeof module !== 'undefined' && module.exports) {
    module.exports = { StorageUtils, CartUtils };
}
