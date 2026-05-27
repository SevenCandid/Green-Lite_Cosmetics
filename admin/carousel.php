<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$msg = '';
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $subtitle = $_POST['subtitle'] ?? '';
    $link = $_POST['link_url'] ?? '';
    $order = $_POST['sort_order'] ?? 0;
    $image_url = $_POST['existing_image'] ?? '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "../uploads/carousel/";
        if (!is_dir($target_dir))
            mkdir($target_dir, 0777, true);
        $file_name = uniqid() . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $file_name)) {
            $image_url = 'uploads/carousel/' . $file_name;
        }
    }

    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO carousel (shop_id, title, subtitle, link_url, image_url, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([SHOP_ID, $title, $subtitle, $link, $image_url, $order]);
    } elseif ($action === 'edit') {
        $stmt = $pdo->prepare("UPDATE carousel SET title=?, subtitle=?, link_url=?, image_url=?, sort_order=? WHERE id=? AND shop_id=?");
        $stmt->execute([$title, $subtitle, $link, $image_url, $order, $id, SHOP_ID]);
    }
    header('Location: carousel.php?msg=Success');
    exit;
}

if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM carousel WHERE id=? AND shop_id=?");
    $stmt->execute([$id, SHOP_ID]);
    header('Location: carousel.php?msg=Deleted');
    exit;
}

$items = $pdo->prepare("SELECT * FROM carousel WHERE shop_id = ? ORDER BY sort_order ASC");
$items->execute([SHOP_ID]);
$carousel = $items->fetchAll();

include 'header.php';
?>
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Hero Banners</h2>
    <a href="carousel.php?action=add"
        class="bg-pink-400 text-white px-6 py-3 rounded-2xl font-bold hover:bg-pink-500 shadow-lg shadow-pink-100 text-sm">
        + Add Banner
    </a>
</div>

<?php if ($action === 'add' || $action === 'edit'):
    $item = null;
    if ($action === 'edit') {
        foreach ($carousel as $c)
            if ($c['id'] == $id)
                $item = $c;
    }
    ?>
    <div class="bg-white rounded-3xl p-6 md:p-10 border border-gray-100 shadow-sm max-w-2xl mb-12">
        <form method="POST" enctype="multipart/form-data" class="space-y-5">
            <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Title</label><input
                    type="text" name="title" value="<?= e($item['title'] ?? '') ?>"
                    class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-pink-100 text-sm">
            </div>
            <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Subtitle</label><input
                    type="text" name="subtitle" value="<?= e($item['subtitle'] ?? '') ?>"
                    class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-pink-100 text-sm">
            </div>
            <div><label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Link URL</label><input
                    type="text" name="link_url" value="<?= e($item['link_url'] ?? '') ?>"
                    class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-pink-100 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Banner Image</label>
                <?php if (isset($item['image_url'])): ?><img src="../<?= e($item['image_url']) ?>"
                        class="w-40 rounded-xl mb-4 shadow-sm"><input type="hidden" name="existing_image"
                        value="<?= $item['image_url'] ?>"><?php endif; ?>
                <input type="file" name="image"
                    class="text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-pink-50 file:text-pink-600 hover:file:bg-pink-100 transition">
            </div>
            <div class="pt-4">
                <button type="submit"
                    class="w-full md:w-auto bg-pink-400 text-white px-10 py-4 rounded-2xl font-bold shadow-lg shadow-pink-100">Save
                    Banner</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 pb-12">
    <?php foreach ($carousel as $c): ?>
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden group">
            <div class="h-40 md:h-48 overflow-hidden"><img src="../<?= e($c['image_url']) ?>"
                    class="w-full h-full object-cover"></div>
            <div class="p-5 flex justify-between items-center">
                <div>
                    <h4 class="font-bold text-gray-900 text-sm"><?= e($c['title']) ?></h4>
                    <p class="text-[10px] text-gray-400 uppercase tracking-wider mt-0.5">Order: <?= $c['sort_order'] ?></p>
                </div>
                <div class="flex gap-1">
                    <a href="carousel.php?action=edit&id=<?= $c['id'] ?>"
                        class="p-2 text-gray-400 hover:text-pink-400 transition"><svg class="w-5 h-5" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg></a>
                    <a href="carousel.php?action=delete&id=<?= $c['id'] ?>" onclick="return confirm('Delete?')"
                        class="p-2 text-gray-400 hover:text-red-400 transition"><svg class="w-5 h-5" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg></a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>