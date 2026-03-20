/**
 * Premium Theme Controller
 * Handles theme switching, cart logic, and UI animations.
 */

let currentCart = [];
let selectedProduct = null;
let selectedExtras = [];

// Theme Management
function setTheme(themeName) {
    document.documentElement.setAttribute('data-theme', themeName);
    localStorage.setItem('preferred_theme', themeName);
    console.log(`Theme set to: ${themeName}`);
}

// Initial Theme Load
document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('preferred_theme') || 'royal';
    setTheme(savedTheme);
    updateCartCount();

    // Smooth Scrolling for Categories
    window.addEventListener('scroll', highlightActiveCategory);
});

function scrollToCategory(e, catId) {
    e.preventDefault();
    const element = document.getElementById(catId);
    if (element) {
        const offset = 100; // Adjust based on sticky nav height
        const elementPosition = element.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - offset;

        window.scrollTo({
            top: offsetPosition,
            behavior: "smooth"
        });
    }
}

function highlightActiveCategory() {
    const sections = document.querySelectorAll('.category-block');
    const navItems = document.querySelectorAll('.category-item');

    let current = "";
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        if (window.pageYOffset >= sectionTop - 150) {
            current = section.getAttribute('id');
        }
    });

    navItems.forEach(item => {
        item.classList.remove('active');
        if (item.getAttribute('href').includes(current)) {
            item.classList.add('active');
        }
    });
}

// Product Modal & Extras Logic
function showProductDetails(productId) {
    selectedProduct = productsData.find(p => p.id == productId);
    if (!selectedProduct) return;

    selectedExtras = [];

    $('#modalProductName').text(selectedProduct.product_name);
    $('#modalProductDescription').text(selectedProduct.product_description);
    $('#modalProductImage').attr('src', selectedProduct.product_image_url);
    $('#modalCurrencySymbol').text(currencySymbol);

    updateModalPrice();
    loadExtraIngredients(productId);

    $('#productModal').modal('show');
}

function loadExtraIngredients(productId) {
    const container = $('#extraIngredientsList');
    container.empty();

    const extras = ingredientsData.filter(i => i.product_id == productId);
    if (extras.length === 0) {
        $('#extraIngredientsSection').hide();
        return;
    }

    $('#extraIngredientsSection').show();
    extras.forEach(extra => {
        const chip = $(`
            <div class="ingredient-chip p-2 m-1 rounded border" style="cursor: pointer; transition: 0.2s; background: var(--glass); border-color: var(--glass-border);" data-id="${extra.id}">
                <small>${extra.ingredient_name}</small>
                <span class="ml-1 font-weight-bold" style="color: var(--primary);">+${currencySymbol}${extra.extra_price}</span>
            </div>
        `);

        chip.on('click', () => toggleExtra(extra, chip));
        container.append(chip);
    });
}

function toggleExtra(extra, chip) {
    const index = selectedExtras.findIndex(e => e.id === extra.id);
    if (index > -1) {
        selectedExtras.splice(index, 1);
        chip.css({background: 'var(--glass)', borderColor: 'var(--glass-border)'});
    } else {
        selectedExtras.push(extra);
        chip.css({background: 'var(--primary)', borderColor: 'var(--primary)', color: 'white'});
    }
    updateModalPrice();
}

function updateModalPrice() {
    const basePrice = parseFloat(selectedProduct.product_price);
    const extrasTotal = selectedExtras.reduce((sum, e) => sum + parseFloat(e.extra_price), 0);
    $('#modalTotalPrice').text((basePrice + extrasTotal).toFixed(2));
}

// Cart Management
function handleAddToCart(productId) {
    const product = productsData.find(p => p.id == productId);
    const extras = ingredientsData.filter(i => i.product_id == productId);

    if (extras.length > 0) {
        showProductDetails(productId);
    } else {
        addToCart(product, []);
    }
}

function confirmAddToCart() {
    addToCart(selectedProduct, [...selectedExtras]);
    $('#productModal').modal('hide');
}

function addToCart(product, extras) {
    const cartItem = {
        uniqueId: Date.now(),
        id: product.id,
        name: product.name || product.product_name,
        price: parseFloat(product.product_price),
        extras: extras,
        totalPrice: parseFloat(product.product_price) + extras.reduce((sum, e) => sum + parseFloat(e.extra_price), 0)
    };

    currentCart.push(cartItem);
    updateCartCount();
    renderCart();

    // Visual Feedback
    showToast(`${cartItem.name} sepete eklendi!`);
}

function updateCartCount() {
    $('#cartCount').text(currentCart.length);
}

function renderCart() {
    const container = $('#cartItemsList');
    container.empty();

    let total = 0;
    currentCart.forEach(item => {
        total += item.totalPrice;
        const html = `
            <div class="cart-item d-flex justify-content-between align-items-center p-3 mb-2 rounded" style="background: var(--glass); border: 1px solid var(--glass-border);">
                <div>
                    <h6 class="mb-0 font-weight-bold">${item.name}</h6>
                    ${item.extras.map(e => `<small class="d-block opacity-75">+ ${e.ingredient_name}</small>`).join('')}
                </div>
                <div class="text-right">
                    <div class="font-weight-bold" style="color: var(--primary);">${currencySymbol}${item.totalPrice.toFixed(2)}</div>
                    <button class="btn btn-sm text-danger" onclick="removeFromCart(${item.uniqueId})"><i class="fas fa-trash-alt"></i></button>
                </div>
            </div>
        `;
        container.append(html);
    });

    $('#cartTotal').text(total.toFixed(2));
    $('.currency').text(currencySymbol);
}

function removeFromCart(uniqueId) {
    currentCart = currentCart.filter(item => item.uniqueId !== uniqueId);
    updateCartCount();
    renderCart();
}

// Order & Waiter Logic
function callWaiter() {
    if (confirm('Garson çağırmak istediğinize emin misiniz?')) {
        // Mock API call - in production, this would hit call_waiter.php
        showToast('Garson çağrıldı! Lütfen bekleyin.', 'success');
        console.log('Calling waiter for user:', userId);
    }
}

function proceedToCheckout() {
    if (currentCart.length === 0) {
        alert('Sepetiniz boş!');
        return;
    }
    // Implement redirect to checkout or checkout modal logic
    alert('Ödeme sayfasına yönlendiriliyorsunuz...');
}

// Utility
function showToast(message, type = 'info') {
    // Simple alert for now, can be replaced with a premium toast notification
    console.log(`Toast (${type}): ${message}`);
}
