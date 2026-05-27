<?php
include 'includes/header.php';
$stmt = $pdo->prepare("SELECT * FROM gallery WHERE shop_id = ? ORDER BY created_at DESC");
$stmt->execute([SHOP_ID]);
$photos = $stmt->fetchAll();
?>

<div class="bg-soft-nude py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-900">
        <h1 class="text-5xl font-display font-bold mb-6">Our Aesthetic</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Witness the glow of our community and get inspired by our clean beauty rituals.</p>
    </div>
</div>

<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (empty($photos)): ?>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Placeholder images if none in DB -->
                <div class="rounded-3xl overflow-hidden aspect-[4/5] bg-gray-100">
                     <img src="https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
                </div>
                <div class="rounded-3xl overflow-hidden aspect-square bg-gray-100 md:mt-12">
                     <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
                </div>
                <div class="rounded-3xl overflow-hidden aspect-[4/5] bg-gray-100">
                     <img src="https://images.unsplash.com/photo-1571781926291-c477ebfd024b?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
                </div>
                <div class="rounded-3xl overflow-hidden aspect-square bg-gray-100 md:mt-12">
                     <img src="https://images.unsplash.com/photo-1481349518771-20055b2a7b24?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
                </div>
            </div>
        <?php else: ?>
            <div class="columns-2 md:columns-4 gap-8 space-y-8">
                <?php foreach ($photos as $photo): ?>
                    <div class="break-inside-avoid rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300">
                        <img src="<?= e($photo['image_url']) ?>" alt="<?= e($photo['caption']) ?>" class="w-full h-auto">
                        <?php if ($photo['caption']): ?>
                            <div class="p-4 bg-white text-sm text-gray-500 italic"><?= e($photo['caption']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
