<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    if ($_FILES['image']['error'] === 0) {
        $target_dir = "../uploads/gallery/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);
        $file_name = uniqid() . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $file_name)) {
            $stmt = $pdo->prepare("INSERT INTO gallery (shop_id, image_url, caption) VALUES (?, ?, ?)");
            $stmt->execute([SHOP_ID, 'uploads/gallery/' . $file_name, $_POST['caption'] ?? '']);
        }
    }
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ? AND shop_id = ?");
    $stmt->execute([$_GET['delete'], SHOP_ID]);
}

$photos = $pdo->prepare("SELECT * FROM gallery WHERE shop_id = ? ORDER BY created_at DESC");
$photos->execute([SHOP_ID]);
$gallery = $photos->fetchAll();

include 'header.php';
?>
<h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-10">Brand Gallery</h2>

<div class="bg-white rounded-3xl p-6 md:p-10 border border-gray-100 shadow-sm max-w-xl mb-12">
    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Upload New Photo</h3>
    <form method="POST" enctype="multipart/form-data" class="space-y-4 md:space-y-6">
        <input type="file" name="image" required
            class="text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-pink-50 file:text-pink-600 hover:file:bg-pink-100 transition">
        <input type="text" name="caption" placeholder="Image caption (optional)"
            class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-pink-100 outline-none">
        <div class="pt-2">
            <button type="submit"
                class="w-full md:w-auto bg-pink-400 text-white px-10 py-4 rounded-2xl font-bold shadow-lg shadow-pink-100 text-sm">Upload
                to Gallery</button>
        </div>
    </form>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 md:gap-6 pb-12">
    <?php foreach ($gallery as $g): ?>
        <div class="relative group aspect-square rounded-2xl overflow-hidden border border-gray-50 shadow-sm bg-gray-50">
            <img src="../<?= e($g['image_url']) ?>" class="w-full h-full object-cover">
            <a href="gallery.php?delete=<?= $g['id'] ?>" onclick="return confirm('Delete?')"
                class="absolute top-2 right-2 bg-red-400 text-white p-2 rounded-xl opacity-0 md:group-hover:opacity-100 transition shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
            <!-- Mobile delete indicator if needed, but caption is better -->
            <div class="md:hidden absolute bottom-0 left-0 right-0 bg-black/40 backdrop-blur-sm p-2">
                <a href="gallery.php?delete=<?= $g['id'] ?>" onclick="return confirm('Delete?')"
                    class="text-white flex justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>