<?php
include 'includes/header.php';

// Handle Order Submission
$order_placed = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = $_POST['name'] ?? '';
    $customer_email = $_POST['email'] ?? '';
    $customer_phone = $_POST['phone'] ?? '';
    $customer_address = $_POST['address'] ?? '';
    $cart_data = json_decode($_POST['cart_json'], true);

    if (!empty($customer_name) && !empty($customer_email) && !empty($cart_data)) {
        $pdo->beginTransaction();
        try {
            $total_amount = 0;
            foreach ($cart_data as $item) {
                $total_amount += $item['price'] * $item['quantity'];
            }

            $stmt = $pdo->prepare("INSERT INTO orders (shop_id, customer_name, customer_email, customer_phone, customer_address, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([SHOP_ID, $customer_name, $customer_email, $customer_phone, $customer_address, $total_amount]);
            $order_id = $pdo->lastInsertId();

            $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cart_data as $item) {
                $item_stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }

            $pdo->commit();
            $order_placed = true;
            echo "<script>localStorage.removeItem('gl_cart'); window.location.href='confirmation.php?id=$order_id';</script>";
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Failed to place order: " . $e->getMessage();
        }
    }
}
?>

<div class="bg-soft-nude py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-display font-bold text-gray-900">Checkout</h1>
        <p class="mt-4 text-gray-600">Complete your order details below.</p>
    </div>
</div>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" id="checkout-form" class="grid lg:grid-cols-2 gap-20">
            <!-- Shipping Info -->
            <div class="space-y-8">
                <h3 class="text-2xl font-bold text-gray-900">Shipment Details</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="name" required
                            class="w-full bg-white border border-pink-100 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary focus:border-transparent transition outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" required
                            class="w-full bg-white border border-pink-100 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary focus:border-transparent transition outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" name="phone"
                            class="w-full bg-white border border-pink-100 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary focus:border-transparent transition outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Shipping Address</label>
                        <textarea name="address" rows="4" required
                            class="w-full bg-white border border-pink-100 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-primary focus:border-transparent transition outline-none"></textarea>
                    </div>
                </div>
                <input type="hidden" name="cart_json" id="cart_json">

                <div class="bg-pink-50 p-6 rounded-3xl mt-12 flex items-start space-x-4">
                    <svg class="w-6 h-6 text-primary flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm text-gray-600">Manual payment processing. Our team will contact you once the order
                        is submitted to finalize payment and shipping.</p>
                </div>
            </div>

            <!-- Summary Table -->
            <div>
                <div class="bg-white rounded-3xl border border-pink-50 p-8 shadow-sm">
                    <h3 class="text-xl font-bold text-gray-900 mb-8 font-display">Your Selection</h3>
                    <div id="checkout-items" class="space-y-6 mb-8">
                        <!-- Filled by JS -->
                    </div>
                    <div class="border-t border-pink-50 pt-6 space-y-4">
                        <div class="flex justify-between text-lg font-bold text-gray-900">
                            <span>Total Payable</span>
                            <span id="checkout-total">GH₵0.00</span>
                        </div>
                    </div>
                    <button type="submit"
                        class="mt-10 w-full bg-primary text-white py-5 rounded-2xl font-bold text-lg shadow-xl shadow-pink-100 hover:bg-primary-dark transition tracking-wide">
                        Place My Order
                    </button>
                    <p class="mt-6 text-center"><a href="cart.php"
                            class="text-gray-400 hover:text-primary transition text-sm">Return to shopping bag</a></p>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    function loadCheckout() {
        const itemsContainer = document.getElementById('checkout-items');
        const totalEl = document.getElementById('checkout-total');
        const cartInput = document.getElementById('cart_json');

        if (cart.length === 0) {
            window.location.href = 'shop.php';
            return;
        }

        cartInput.value = JSON.stringify(cart);
        let html = '';
        let total = 0;

        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            html += `
                <div class="flex justify-between items-center text-sm">
                    <div class="flex items-center gap-4">
                        <span class="w-6 h-6 bg-pink-100 flex items-center justify-center rounded-full text-[10px] font-bold text-primary">${item.quantity}</span>
                        <span class="text-gray-600 font-medium">${item.name}</span>
                    </div>
                    <span class="font-bold text-gray-900">GH₵${itemTotal.toFixed(2)}</span>
                </div>
            `;
        });

        itemsContainer.innerHTML = html;
        totalEl.textContent = `GH₵${total.toFixed(2)}`;
    }

    window.addEventListener('load', loadCheckout);
</script>

<?php include 'includes/footer.php'; ?>