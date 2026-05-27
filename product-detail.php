<?php
include 'includes/header.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND shop_id = ? AND status = 'published'");
$stmt->execute([$id, SHOP_ID]);
$product = $stmt->fetch();

if (!$product) {
    echo '<div class="py-40 text-center"><h1 class="text-3xl font-bold">Product not found.</h1><a href="shop.php" class="text-primary mt-4 inline-block">Back to Shop</a></div>';
    include 'includes/footer.php';
    exit;
}

// Fetch related items (same category)
$rel_stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? AND shop_id = ? AND status = 'published' LIMIT 4");
$rel_stmt->execute([$product['category'], $id, SHOP_ID]);
$relatedProducts = $rel_stmt->fetchAll();
?>

<section class="pb-32 pt-8 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-10 md:gap-16 items-start">
            <!-- Image Section -->
            <div class="relative group">
                <div
                    class="overflow-hidden rounded-[2rem] md:rounded-[3rem] bg-gray-100 aspect-square shadow-xl md:shadow-2xl md:shadow-pink-100">
                    <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>"
                        class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Details Section -->
            <div class="px-2 md:px-0 mt-8 md:mt-0">
                <nav class="flex text-[10px] uppercase tracking-widest font-bold text-gray-400 mb-6"
                    aria-label="Breadcrumb">
                    <ol class="flex space-x-2">
                        <li><a href="shop.php" class="hover:text-primary transition">Shop</a></li>
                        <li><span>/</span></li>
                        <li><span class="text-primary"><?= e($product['category']) ?></span></li>
                    </ol>
                </nav>

                <h1 class="text-3xl md:text-5xl font-display font-bold text-gray-900 leading-tight">
                    <?= e($product['name']) ?></h1>
                <p class="text-2xl md:text-3xl font-light text-primary mt-4 md:mt-6 tracking-tight">
                    <?= formatPrice($product['price']) ?></p>

                <div class="mt-8 prose prose-pink text-sm md:text-base text-gray-600 leading-relaxed max-w-none">
                    <?= nl2br(e($product['description'])) ?>
                </div>

                <div class="mt-10 md:mt-12 space-y-4 hidden md:block">
                    <div class="flex items-center border border-gray-200 rounded-2xl w-max bg-white p-1">
                        <button onclick="decrementQty()"
                            class="px-5 py-3 text-gray-400 hover:text-gray-900 transition">-</button>
                        <input type="number" id="qty-input" value="1" min="1"
                            class="w-14 text-center bg-transparent border-none font-bold text-gray-800 focus:ring-0">
                        <button onclick="incrementQty()"
                            class="px-5 py-3 text-gray-400 hover:text-gray-900 transition">+</button>
                    </div>

                    <button onclick="handleAddToCart()"
                        class="w-full md:w-auto bg-primary text-white px-16 py-5 rounded-2xl font-bold text-lg shadow-xl shadow-pink-100 hover:bg-primary-dark transition-all transform hover:-translate-y-1">
                        Add to Shopping Bag
                    </button>
                </div>

                <!-- Mobile Floating Sticky BAR (for product page only) -->
                <div
                    class="md:hidden fixed bottom-[72px] left-0 right-0 z-[60] p-4 animate-in fade-in slide-in-from-bottom-5 duration-500">
                    <div
                        class="bg-white/90 backdrop-blur-xl p-3 rounded-2xl shadow-2xl border border-pink-50 flex items-center justify-between gap-4">
                        <div class="flex items-center border border-gray-100 rounded-xl bg-white p-0.5">
                            <button onclick="decrementQty()"
                                class="w-10 h-10 flex items-center justify-center text-gray-400">-</button>
                            <input type="number" id="qty-input-mobile" value="1" min="1" readonly
                                class="w-8 text-center bg-transparent border-none font-bold text-gray-800 text-sm p-0">
                            <button onclick="incrementQty()"
                                class="w-10 h-10 flex items-center justify-center text-gray-400">+</button>
                        </div>
                        <button onclick="handleAddToCart(true)"
                            class="flex-grow bg-primary text-white py-4 rounded-xl font-bold text-sm shadow-lg shadow-pink-100 active:scale-95 transition">
                            Add to Bag • <?= formatPrice($product['price']) ?>
                        </button>
                    </div>
                </div>

                <div class="mt-12 md:mt-16 pt-12 md:pt-16 border-t border-pink-50 grid grid-cols-2 gap-6 md:gap-8">
                    <div class="flex items-center space-x-4">
                        <svg class="h-6 w-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span
                            class="text-[10px] md:text-sm font-bold uppercase tracking-wider text-gray-900">Plastic-Free</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <svg class="h-6 w-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-[10px] md:text-sm font-bold uppercase tracking-wider text-gray-900">Derm
                            Tested</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if (!empty($relatedProducts)): ?>
    <section class="py-24 border-t border-pink-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-display font-bold text-gray-900 mb-12 text-center">You May Also Like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                <?php foreach ($relatedProducts as $item): ?>
                    <div class="group">
                        <div class="overflow-hidden rounded-2xl bg-gray-100 aspect-square">
                            <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['name']) ?>"
                                class="object-cover w-full h-full group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="mt-6 text-center">
                            <h3 class="text-lg font-medium text-gray-900"><a href="product-detail.php?id=<?= $item['id'] ?>"
                                    class="hover:text-primary transition"><?= e($item['name']) ?></a></h3>
                            <p class="mt-2 text-gray-500"><?= formatPrice($item['price']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<script>
    function incrementQty() {
        const inputs = [document.getElementById('qty-input'), document.getElementById('qty-input-mobile')];
        inputs.forEach(input => { if(input) input.value = parseInt(input.value) + 1; });
    }
    function decrementQty() {
        const inputs = [document.getElementById('qty-input'), document.getElementById('qty-input-mobile')];
        inputs.forEach(input => { 
            if(input && parseInt(input.value) > 1) input.value = parseInt(input.value) - 1; 
        });
    }
    function handleAddToCart(isMobile = false) {
        const inputId = isMobile ? 'qty-input-mobile' : 'qty-input';
        const el = document.getElementById(inputId);
        if(!el) return;
        const qty = parseInt(el.value);
        for(let i=0; i<qty; i++) {
            addToCart(<?= $product['id'] ?>, '<?= e($product['name']) ?>', <?= $product['price'] ?>, '<?= e($product['image_url']) ?>');
        }
    }
</script>

<?php include 'includes/footer.php'; ?>