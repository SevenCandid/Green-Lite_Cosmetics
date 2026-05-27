<?php
include 'includes/header.php';

// Fetch carousel items
$stmt = $pdo->prepare("SELECT * FROM carousel WHERE shop_id = ? ORDER BY sort_order ASC");
$stmt->execute([SHOP_ID]);
$carouselItems = $stmt->fetchAll();

// Fetch featured products
$stmt = $pdo->prepare("SELECT * FROM products WHERE shop_id = ? AND is_featured = 1 AND status = 'published' LIMIT 4");
$stmt->execute([SHOP_ID]);
$featuredProducts = $stmt->fetchAll();
?>

<!-- Hero Slider -->
<section class="relative h-[600px] bg-soft-nude overflow-hidden">
    <?php if (empty($carouselItems)): ?>
        <!-- Default Hero if no carousel items -->
        <div class="absolute inset-0 flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="max-w-xl">
                    <h1 class="text-5xl md:text-6xl font-display font-bold text-gray-900 leading-tight">
                        Glow Naturally with <span class="text-primary italic">Green Lite</span>
                    </h1>
                    <p class="mt-6 text-lg text-gray-600 leading-relaxed">
                        Discover our collection of clean, sustainable cosmetics designed to enhance your unique beauty without filters.
                    </p>
                    <div class="mt-8 flex flex-row items-center space-x-3">
                        <a href="shop.php" class="bg-primary text-white px-6 py-2.5 rounded-full font-bold hover:bg-primary-dark transition shadow-lg text-[11px] md:text-sm tracking-wide whitespace-nowrap">Shop Collection</a>
                        <a href="gallery.php" class="bg-white text-gray-700 border border-gray-100 px-6 py-2.5 rounded-full font-bold hover:bg-gray-50 transition text-[11px] md:text-sm tracking-wide whitespace-nowrap">View Gallery</a>
                    </div>
                </div>
            </div>
            <div class="absolute right-0 top-0 bottom-0 w-1/2 bg-[url('https://images.unsplash.com/photo-1596462502278-27bfdc4033c8?auto=format&fit=crop&q=80')] bg-cover bg-center hidden md:block">
                <div class="absolute inset-0 bg-gradient-to-l from-transparent to-soft-nude"></div>
            </div>
        </div>
    <?php else: ?>
        <!-- Dynamic Carousel (JS handled) -->
        <div id="hero-carousel" class="relative h-full">
            <?php foreach ($carouselItems as $idx => $item): ?>
                <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 <?= $idx === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' ?>">
                     <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('<?= e($item['image_url']) ?>')">
                        <div class="absolute inset-0 bg-black/40"></div>
                     </div>
                     <div class="absolute inset-0 flex items-center z-20">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-white drop-shadow-2xl">
                            <div class="max-w-xl">
                                <h1 class="text-5xl md:text-6xl font-display font-bold leading-tight [text-shadow:0_4px_8px_rgba(0,0,0,0.3)]">
                                    <?= formatHeroTitle($item['title']) ?>
                                </h1>
                                <p class="mt-6 text-lg text-white/95 leading-relaxed font-medium [text-shadow:0_2px_4px_rgba(0,0,0,0.2)]">
                                    <?= e($item['subtitle']) ?>
                                </p>
                                <div class="mt-8 flex flex-row items-center space-x-3 pointer-events-auto">
                                    <a href="shop.php" class="bg-primary text-white px-6 py-2.5 rounded-full font-bold hover:bg-primary-dark transition shadow-xl text-[11px] md:text-sm tracking-wide whitespace-nowrap active:scale-95">Shop Collection</a>
                                    <a href="gallery.php" class="bg-white/90 backdrop-blur text-gray-800 border-none px-6 py-2.5 rounded-full font-bold hover:bg-white transition text-[11px] md:text-sm tracking-wide whitespace-nowrap active:scale-95 shadow-lg">View Gallery</a>
                                    <?php if ($item['link_url']): ?>
                                        <a href="<?= e($item['link_url']) ?>" class="hidden lg:inline-block bg-gray-900/60 backdrop-blur-md text-white border border-white/20 px-6 py-2.5 rounded-full font-bold hover:bg-gray-900 transition text-[11px] md:text-sm tracking-wide whitespace-nowrap">Explore More</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                     </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Animated Features Bar -->
<section class="py-5 bg-white border-y border-pink-50 overflow-hidden features-marquee">
    <div class="animate-marquee flex items-center">
        <!-- Original Set -->
        <div class="flex items-center space-x-12 px-6">
            <div class="flex items-center space-x-3">
                <div class="bg-pink-50 p-2 rounded-full"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></div>
                <div class="flex flex-col">
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-gray-900 leading-tight">Fast Shipping</span>
                    <span class="text-[9px] md:text-[10px] text-gray-400 font-normal">2-3 business days</span>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="bg-pink-50 p-2 rounded-full"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
                <div class="flex flex-col">
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-gray-900 leading-tight">Clean Beauty</span>
                    <span class="text-[9px] md:text-[10px] text-gray-400 font-normal">100% Vegan & Non-Toxic</span>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="bg-pink-50 p-2 rounded-full"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg></div>
                <div class="flex flex-col">
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-gray-900 leading-tight">Eco-Friendly</span>
                    <span class="text-[9px] md:text-[10px] text-gray-400 font-normal">Sustainable Packaging</span>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="bg-pink-50 p-2 rounded-full"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div>
                <div class="flex flex-col">
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-gray-900 leading-tight">Expert Support</span>
                    <span class="text-[9px] md:text-[10px] text-gray-400 font-normal">24/7 Consultation</span>
                </div>
            </div>
        </div>
        <!-- Duplicated Set for Loop -->
        <div class="flex items-center space-x-12 px-6">
            <div class="flex items-center space-x-3">
                <div class="bg-pink-50 p-2 rounded-full"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></div>
                <div class="flex flex-col">
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-gray-900 leading-tight">Fast Shipping</span>
                    <span class="text-[9px] md:text-[10px] text-gray-400 font-normal">2-3 business days</span>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="bg-pink-50 p-2 rounded-full"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
                <div class="flex flex-col">
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-gray-900 leading-tight">Clean Beauty</span>
                    <span class="text-[9px] md:text-[10px] text-gray-400 font-normal">100% Vegan & Non-Toxic</span>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="bg-pink-50 p-2 rounded-full"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg></div>
                <div class="flex flex-col">
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-gray-900 leading-tight">Eco-Friendly</span>
                    <span class="text-[9px] md:text-[10px] text-gray-400 font-normal">Sustainable Packaging</span>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="bg-pink-50 p-2 rounded-full"><svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div>
                <div class="flex flex-col">
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-gray-900 leading-tight">Expert Support</span>
                    <span class="text-[9px] md:text-[10px] text-gray-400 font-normal">24/7 Consultation</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-16">
            <div>
                <h2 class="text-4xl font-display font-bold text-gray-900">Best Sellers</h2>
                <p class="mt-4 text-gray-500">Our customer favorites, loved for their natural glow.</p>
            </div>
            <a href="shop.php" class="text-primary font-semibold hover:text-primary-dark transition border-b-2 border-primary pb-1">View All Products</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-10">
            <?php if (empty($featuredProducts)): ?>
                <div class="col-span-full py-20 text-center bg-white rounded-3xl border border-dashed border-pink-200">
                    <p class="text-gray-400">Featured products will appear here soon.</p>
                </div>
            <?php else: ?>
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="group product-card">
                        <div class="relative overflow-hidden rounded-2xl md:rounded-3xl bg-gray-100 aspect-[4/5] md:aspect-square">
                            <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>" class="object-cover w-full h-full">
                            <div class="absolute inset-x-0 bottom-0 p-2 md:p-4 translate-y-full group-hover:translate-y-0 transition duration-300 hidden md:block">
                                <button onclick="addToCart(<?= $product['id'] ?>, '<?= e($product['name']) ?>', <?= $product['price'] ?>, '<?= e($product['image_url']) ?>')" class="w-full bg-white/90 backdrop-blur text-gray-900 py-3 rounded-xl font-bold shadow-xl hover:bg-white transition text-sm">Add to Bag</button>
                            </div>
                            <!-- Mobile Quick Add -->
                            <button onclick="addToCart(<?= $product['id'] ?>, '<?= e($product['name']) ?>', <?= $product['price'] ?>, '<?= e($product['image_url']) ?>')" class="md:hidden absolute bottom-3 right-3 bg-white/90 backdrop-blur p-2.5 rounded-full shadow-lg text-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            </button>
                        </div>
                        <div class="mt-4 md:mt-6">
                            <p class="text-[10px] uppercase tracking-widest text-primary font-bold mb-1"><?= e($product['category']) ?></p>
                            <h3 class="text-sm md:text-lg font-bold text-gray-900 leading-snug"><a href="product-detail.php?id=<?= $product['id'] ?>" class="hover:text-primary transition"><?= e($product['name']) ?></a></h3>
                            <p class="mt-1 md:mt-2 text-gray-500 font-medium text-sm"><?= formatPrice($product['price']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
$aboutTitle = getContent($pdo, SHOP_ID, 'homepage', 'about_title', 'Conscious Beauty for the Modern Woman');
$aboutDesc = getContent($pdo, SHOP_ID, 'homepage', 'about_description', 'Founded on the belief that beauty should be simple, sustainable, and empowering. Our formulas are crafted with premium botanical ingredients that nourish your skin while respecting the planet.');
$aboutImage = getContent($pdo, SHOP_ID, 'homepage', 'about_image', 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?auto=format&fit=crop&q=80');
?>
<!-- About Brand -->
<section class="py-24 bg-soft-nude rounded-[4rem] mx-4 sm:mx-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-20 items-center">
        <div class="relative">
            <img src="<?= e($aboutImage) ?>" alt="About" class="rounded-3xl shadow-2xl relative z-10 w-full aspect-[4/5] object-cover">
            <div class="absolute -top-10 -right-10 w-64 h-64 bg-primary/20 rounded-full blur-3xl"></div>
        </div>
        <div>
            <h2 class="text-4xl font-display font-bold text-gray-900"><?= e($aboutTitle) ?></h2>
            <p class="mt-8 text-lg text-gray-600 leading-relaxed">
                <?= nl2br(e($aboutDesc)) ?>
            </p>
            <div class="mt-12 flex flex-col space-y-6">
                <div class="flex items-start space-x-6">
                    <div class="h-12 w-12 rounded-2xl bg-white flex items-center justify-center shadow-lg"><span class="text-primary font-bold">01</span></div>
                    <div><h4 class="text-lg font-bold text-gray-900">Cruelty-Free Always</h4><p class="text-gray-500">We never test on animals and ensure all suppliers share our values.</p></div>
                </div>
                <div class="flex items-start space-x-6">
                    <div class="h-12 w-12 rounded-2xl bg-white flex items-center justify-center shadow-lg"><span class="text-primary font-bold">02</span></div>
                    <div><h4 class="text-lg font-bold text-gray-900">Carbon Neutral</h4><p class="text-gray-500">Supporting reforestation projects for every shipment we send.</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
