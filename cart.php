<?php include 'includes/header.php'; ?>

<div class="bg-soft-nude py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-display font-bold text-gray-900">Your Shopping Bag</h1>
        <p class="mt-4 text-gray-600">Review your clean beauty selection before checkout.</p>
    </div>
</div>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="cart-container" class="grid lg:grid-cols-3 gap-16">
            <!-- Cart Items JS will populate -->
            <div class="lg:col-span-2 space-y-8" id="cart-items">
                <!-- Template for JS -->
                <div class="animate-pulse bg-gray-100 h-40 rounded-3xl"></div>
                <div class="animate-pulse bg-gray-100 h-40 rounded-3xl"></div>
            </div>

            <!-- Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl border border-pink-50 p-8 sticky top-32 shadow-sm">
                    <h3 class="text-xl font-bold text-gray-900 mb-8">Order Summary</h3>
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-gray-500">
                            <span>Subtotal</span>
                            <span id="subtotal">GH₵0.00</span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Shipping</span>
                            <span class="text-primary font-bold">FREE</span>
                        </div>
                        <div class="border-t border-pink-50 pt-4 flex justify-between text-lg font-bold text-gray-900">
                            <span>Total</span>
                            <span id="total">GH₵0.00</span>
                        </div>
                    </div>
                    <a href="checkout.php" id="checkout-btn"
                        class="block w-full text-center bg-primary text-white py-5 rounded-2xl font-bold text-lg shadow-xl shadow-pink-100 hover:bg-primary-dark transition opacity-50 pointer-events-none">
                        Proceed to Checkout
                    </a>
                    <p class="mt-6 text-xs text-center text-gray-400">Taxes calculated at checkout in your country.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function renderCart() {
        const container = document.getElementById('cart-items');
        const subtotalEl = document.getElementById('subtotal');
        const totalEl = document.getElementById('total');
        const checkoutBtn = document.getElementById('checkout-btn');

        if (cart.length === 0) {
            container.innerHTML = `
                <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-pink-200">
                    <p class="text-gray-400 text-lg">Your bag is currently empty.</p>
                    <a href="shop.php" class="mt-6 inline-block text-primary font-bold border-b-2 border-primary pb-1">Start Shopping</a>
                </div>
            `;
            subtotalEl.textContent = 'GH₵0.00';
            totalEl.textContent = 'GH₵0.00';
            checkoutBtn.classList.add('opacity-50', 'pointer-events-none');
            return;
        }

        checkoutBtn.classList.remove('opacity-50', 'pointer-events-none');
        let html = '';
        let total = 0;

        cart.forEach((item, index) => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            html += `
                <div class="flex items-center gap-4 md:gap-8 bg-white p-4 md:p-6 rounded-2xl md:rounded-3xl border border-pink-50 shadow-sm group">
                    <div class="w-20 h-20 md:w-32 md:h-32 flex-shrink-0 bg-gray-100 rounded-xl md:rounded-2xl overflow-hidden">
                        <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-start">
                            <h3 class="text-sm md:text-xl font-bold text-gray-900">${item.name}</h3>
                            <button onclick="removeItem(${index})" class="text-gray-300 hover:text-red-400 transition ml-2">
                                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                        <div class="flex justify-between items-center mt-4 md:mt-6">
                            <div class="flex items-center border border-gray-100 rounded-xl bg-pink-50/30 p-1">
                                <button onclick="updateQty(${index}, -1)" class="px-2 md:px-3 py-1 text-gray-500 hover:text-primary transition">-</button>
                                <span class="w-8 md:w-10 text-center font-bold text-gray-900 text-xs md:text-base">${item.quantity}</span>
                                <button onclick="updateQty(${index}, 1)" class="px-2 md:px-3 py-1 text-gray-500 hover:text-primary transition">+</button>
                            </div>
                            <span class="text-sm md:text-lg font-bold text-gray-900">GH₵${itemTotal.toFixed(2)}</span>
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        subtotalEl.textContent = `GH₵${total.toFixed(2)}`;
        totalEl.textContent = `GH₵${total.toFixed(2)}`;
    }

    function updateQty(index, delta) {
        cart[index].quantity += delta;
        if (cart[index].quantity < 1) {
            removeItem(index);
        } else {
            saveCart();
            renderCart();
            updateCartUI();
        }
    }

    function removeItem(index) {
        cart.splice(index, 1);
        saveCart();
        renderCart();
        updateCartUI();
    }

    window.addEventListener('load', renderCart);
</script>

<?php include 'includes/footer.php'; ?>