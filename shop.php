<?php
include 'includes/header.php';

$category = $_GET['category'] ?? '';
$where = "WHERE shop_id = ? AND status = 'published'";
$params = [SHOP_ID];

if (!empty($category)) {
    $where .= " AND category = ?";
    $params[] = $category;
}

$stmt = $pdo->prepare("SELECT * FROM products $where ORDER BY created_at DESC");
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get unique categories for filter
$cat_stmt = $pdo->prepare("SELECT DISTINCT category FROM products WHERE shop_id = ? AND status = 'published'");
$cat_stmt->execute([SHOP_ID]);
$categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="bg-soft-nude py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-display font-bold text-gray-900">Shop All Products</h1>
        <p class="mt-4 text-gray-600">Explore our curated collection of clean beauty essentials.</p>
    </div>
</div>

<section class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Horizontal Category Filters (More Compact) -->
        <div class="mb-10">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-[10px] font-bold uppercase tracking-widest text-gray-300">Filters</h3>
                <span class="md:hidden text-[9px] text-primary font-bold opacity-50">Swipe &rarr;</span>
            </div>
            <div class="flex overflow-x-auto pb-3 gap-2 no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0">
                <a href="shop.php"
                    class="whitespace-nowrap px-4 py-1.5 rounded-full text-[11px] font-bold transition-all duration-300 <?= empty($category) ? 'bg-primary text-white shadow-md shadow-pink-100' : 'bg-white text-gray-500 border border-pink-50 hover:border-primary hover:text-primary' ?>">
                    All Products
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="shop.php?category=<?= urlencode($cat) ?>"
                        class="whitespace-nowrap px-4 py-1.5 rounded-full text-[11px] font-bold transition-all duration-300 <?= $category === $cat ? 'bg-primary text-white shadow-md shadow-pink-100' : 'bg-white text-gray-500 border border-pink-50 hover:border-primary hover:text-primary' ?>">
                        <?= e($cat) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Product Grid (Higher Density) -->
        <?php if (empty($products)): ?>
            <div class="py-16 text-center bg-white rounded-[2rem] border border-dashed border-pink-100">
                <p class="text-gray-400 text-sm font-medium">No products found.</p>
                <a href="shop.php"
                    class="mt-4 inline-block text-[11px] uppercase tracking-widest text-primary font-bold border-b border-primary pb-0.5">Clear
                    all</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-3 md:grid-cols-5 lg:grid-cols-6 gap-3 md:gap-6">
                <?php foreach ($products as $product): ?>
                    <div class="group product-card">
                        <div
                            class="relative overflow-hidden rounded-xl md:rounded-2xl bg-gray-100 aspect-[4/5] md:aspect-square">
                            <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>"
                                class="object-cover w-full h-full group-hover:scale-110 transition duration-700">
                            <div
                                class="absolute inset-x-0 bottom-0 p-2 translate-y-full group-hover:translate-y-0 transition duration-300 hidden md:block">
                                <button
                                    onclick="addToCart(<?= $product['id'] ?>, '<?= e($product['name']) ?>', <?= $product['price'] ?>, '<?= e($product['image_url']) ?>')"
                                    class="w-full bg-white/90 backdrop-blur text-gray-900 py-2 rounded-lg font-bold shadow-lg hover:bg-white transition text-[10px] uppercase tracking-tighter">Add
                                    to Bag</button>
                            </div>
                            <!-- Mobile Quick Add (Smaller) -->
                            <button
                                onclick="addToCart(<?= $product['id'] ?>, '<?= e($product['name']) ?>', <?= $product['price'] ?>, '<?= e($product['image_url']) ?>')"
                                class="md:hidden absolute bottom-1.5 right-1.5 bg-white/95 backdrop-blur p-1.5 rounded-full shadow-md text-primary">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                        <div class="mt-3">
                            <p class="text-[8px] uppercase tracking-tighter text-gray-400 font-bold mb-0.5 truncate">
                                <?= e($product['category']) ?></p>
                            <h3 class="text-[11px] md:text-sm font-bold text-gray-900 leading-tight truncate"><a
                                    href="product-detail.php?id=<?= $product['id'] ?>"
                                    class="hover:text-primary transition"><?= e($product['name']) ?></a></h3>
                            <p class="mt-0.5 text-gray-500 font-bold text-[10px] md:text-xs tracking-tighter">
                                <?= formatPrice($product['price']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>