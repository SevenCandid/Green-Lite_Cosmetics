<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$msg = '';

// Helper to update site content
function updateContent($pdo, $section, $key, $value)
{
    // Check if exists
    $stmt = $pdo->prepare("SELECT id FROM site_content WHERE shop_id = ? AND section = ? AND content_key = ?");
    $stmt->execute([SHOP_ID, $section, $key]);
    if ($stmt->fetch()) {
        $stmt = $pdo->prepare("UPDATE site_content SET content_value = ? WHERE shop_id = ? AND section = ? AND content_key = ?");
        $stmt->execute([$value, SHOP_ID, $section, $key]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO site_content (shop_id, section, content_key, content_value) VALUES (?, ?, ?, ?)");
        $stmt->execute([SHOP_ID, $section, $key, $value]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $color = $_POST['primary_color'];

    $stmt = $pdo->prepare("UPDATE shops SET name = ?, contact_email = ?, primary_color = ? WHERE id = ?");
    $stmt->execute([$name, $email, $color, SHOP_ID]);

    // Update About Content
    updateContent($pdo, 'homepage', 'about_title', $_POST['about_title']);
    updateContent($pdo, 'homepage', 'about_description', $_POST['about_description']);

    // Handle Image Upload
    if (!empty($_FILES['about_image']['name'])) {
        $target_dir = "../assets/images/";
        if (!file_exists($target_dir))
            mkdir($target_dir, 0777, true);

        $file_ext = pathinfo($_FILES['about_image']['name'], PATHINFO_EXTENSION);
        $file_name = "about_" . time() . "." . $file_ext;
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['about_image']['tmp_name'], $target_file)) {
            $image_path = "assets/images/" . $file_name;
            updateContent($pdo, 'homepage', 'about_image', $image_path);
        }
    }

    $msg = "Settings and Homepage Content updated successfully.";
    $shop = getShopSettings($pdo, SHOP_ID);
}

include 'header.php';
?>

<div class="flex justify-between items-center mb-10">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Shop Settings</h2>
</div>

<?php if ($msg): ?>
    <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-8 border border-green-100 font-medium text-sm"><?= e($msg) ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12">
    <!-- Brand Settings -->
    <div class="bg-white rounded-3xl p-6 md:p-10 border border-gray-100 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-8 flex items-center gap-2">
            <span class="w-2 h-6 bg-pink-400 rounded-full"></span>
            Brand Settings
        </h3>
        <form method="POST" class="space-y-6 md:space-y-8">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Shop Name</label>
                <input type="text" name="name" value="<?= e($shop['name']) ?>" required
                    class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-pink-100 outline-none transition font-bold text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Contact
                    Email</label>
                <input type="email" name="email" value="<?= e($shop['contact_email']) ?>" required
                    class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-pink-100 outline-none transition font-bold text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Primary
                    Color</label>
                <div class="flex items-center gap-6 mt-4">
                    <div class="relative w-16 h-16 rounded-2xl overflow-hidden shadow-inner border border-gray-100">
                        <input type="color" name="primary_color" value="<?= e($shop['primary_color']) ?>"
                            class="absolute inset-0 w-full h-full scale-150 cursor-pointer border-none p-0">
                    </div>
                    <span
                        class="text-sm font-bold text-gray-900 tracking-widest uppercase font-sans"><?= e($shop['primary_color']) ?></span>
                </div>
            </div>

            <!-- About Section Fields (Hidden in standard POST but managed here) -->
            <input type="hidden" name="about_title"
                value="<?= e(getContent($pdo, SHOP_ID, 'homepage', 'about_title', 'Conscious Beauty for the Modern Woman')) ?>">
            <input type="hidden" name="about_description"
                value="<?= e(getContent($pdo, SHOP_ID, 'homepage', 'about_description', 'Founded on the belief that beauty should be simple, sustainable, and empowering.')) ?>">

            <div class="pt-6 border-t border-gray-50">
                <button type="submit"
                    class="w-full md:w-auto bg-pink-400 text-white px-12 py-4 rounded-2xl font-bold hover:bg-pink-500 transition shadow-lg shadow-pink-100 text-sm">
                    Save Brand Settings
                </button>
            </div>
        </form>
    </div>

    <!-- Homepage Content Settings -->
    <div class="bg-white rounded-3xl p-6 md:p-10 border border-gray-100 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-8 flex items-center gap-2">
            <span class="w-2 h-6 bg-pink-400 rounded-full"></span>
            Homepage Content
        </h3>
        <form method="POST" enctype="multipart/form-data" class="space-y-6 md:space-y-8">
            <!-- Hidden shop defaults to keep them synced -->
            <input type="hidden" name="name" value="<?= e($shop['name']) ?>">
            <input type="hidden" name="email" value="<?= e($shop['contact_email']) ?>">
            <input type="hidden" name="primary_color" value="<?= e($shop['primary_color']) ?>">

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">About Section
                    Title</label>
                <input type="text" name="about_title"
                    value="<?= e(getContent($pdo, SHOP_ID, 'homepage', 'about_title', 'Conscious Beauty for the Modern Woman')) ?>"
                    required
                    class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-pink-100 outline-none transition font-bold text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">About
                    Description</label>
                <textarea name="about_description" rows="5" required
                    class="w-full bg-gray-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-pink-100 outline-none transition font-medium text-sm leading-relaxed"><?= e(getContent($pdo, SHOP_ID, 'homepage', 'about_description', 'Founded on the belief that beauty should be simple, sustainable, and empowering.')) ?></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">About Image</label>
                <?php
                $aboutImg = getContent($pdo, SHOP_ID, 'homepage', 'about_image');
                if ($aboutImg):
                    ?>
                    <div class="mb-4">
                        <img src="../<?= e($aboutImg) ?>"
                            class="w-full h-32 object-cover rounded-2xl border border-gray-100">
                    </div>
                <?php endif; ?>
                <input type="file" name="about_image"
                    class="w-full text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-pink-50 file:text-pink-600 hover:file:bg-pink-100 transition">
            </div>

            <div class="pt-6 border-t border-gray-50">
                <button type="submit"
                    class="w-full md:w-auto bg-gray-900 text-white px-12 py-4 rounded-2xl font-bold hover:bg-black transition shadow-lg text-sm">
                    Update Homepage
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>