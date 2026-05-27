<?php
include 'includes/header.php';
$order_id = $_GET['id'] ?? 'Unknown';
?>

<section class="py-40 text-center">
    <div class="max-w-2xl mx-auto px-4">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-10 text-green-500">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
        </div>
        <h1 class="text-5xl font-display font-bold text-gray-900 mb-6">Thank You!</h1>
        <p class="text-xl text-gray-500 leading-relaxed mb-12">
            Your order <span class="font-bold text-primary">#<?= e($order_id) ?></span> has been placed successfully. We've sent a confirmation email to your inbox and our team will contact you shortly for payment.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="shop.php" class="bg-primary text-white px-10 py-4 rounded-2xl font-bold shadow-lg shadow-pink-100 hover:bg-primary-dark transition">Continue Shopping</a>
            <a href="index.php" class="bg-white text-gray-600 border border-gray-100 px-10 py-4 rounded-2xl font-bold hover:bg-gray-50 transition">Back to Homepage</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
