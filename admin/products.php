<?php
require_once 'products_logic.php'; // This file handles the POST/GET logic and DB fetching
include 'header.php';
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
        <?= $action === 'list' ? 'Products' : ($action === 'add' ? 'Add Product' : 'Edit Product') ?>
    </h2>
    <?php if ($action === 'list'): ?>
        <a href="products.php?action=add"
            class="bg-pink-400 text-white px-6 py-3 rounded-2xl font-bold hover:bg-pink-500 transition shadow-lg shadow-pink-100 text-sm flex items-center gap-2">
            <span>+ Add New Product</span>
        </a>
    <?php else: ?>
        <a href="products.php" class="text-gray-500 font-bold hover:underline text-sm">← Back to List</a>
    <?php endif; ?>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-8 border border-green-100 font-medium text-sm">
        <?= e($_GET['msg']) ?>
    </div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
    <div class="bg-white rounded-2xl border border-gray-50 overflow-hidden shadow-sm overflow-x-auto">
        <table class="w-full text-left min-w-[600px]">
            <thead class="bg-gray-50/30 border-b border-gray-50">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase text-gray-400 tracking-widest">Image</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase text-gray-400 tracking-widest">Name</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase text-gray-400 tracking-widest">Price</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase text-gray-400 tracking-widest">Status</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase text-gray-400 tracking-widest text-right">Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($products as $p): ?>
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4">
                            <img src="../<?= e($p['image_url']) ?>"
                                class="w-10 h-10 rounded-lg object-cover bg-gray-50 border border-gray-100">
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900 text-xs"><?= e($p['name']) ?></div>
                            <div class="text-[9px] text-gray-400 mt-0.5 uppercase tracking-tight font-medium">
                                <?= e($p['category']) ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-bold text-gray-700 text-xs"><?= formatPrice($p['price']) ?></td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-0.5 rounded-lg text-[9px] font-bold uppercase <?= $p['status'] === 'published' ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' ?>">
                                <?= e($p['status']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-1">
                                <a href="products.php?action=edit&id=<?= $p['id'] ?>"
                                    class="p-2 text-gray-400 hover:text-pink-400 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <a href="products.php?action=delete&id=<?= $p['id'] ?>"
                                    onclick="return confirm('Are you sure?')"
                                    class="p-2 text-gray-400 hover:text-red-400 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <!-- Add/Edit Form -->
    <div class="bg-white rounded-2xl p-6 md:p-8 border border-gray-50 shadow-sm max-w-4xl mx-auto">
        <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Product
                        Name</label>
                    <input type="text" name="name" value="<?= e($product['name'] ?? '') ?>" required
                        class="w-full bg-gray-50/50 border-none rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-pink-100 text-xs font-medium">
                </div>
                <div>
                    <label
                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Category</label>
                    <input type="text" name="category" placeholder="e.g. Skincare"
                        value="<?= e($product['category'] ?? '') ?>"
                        class="w-full bg-gray-50/50 border-none rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-pink-100 text-xs font-medium">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Price
                        (GH₵)</label>
                    <input type="number" step="0.01" name="price" value="<?= e($product['price'] ?? '') ?>" required
                        class="w-full bg-gray-50/50 border-none rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-pink-100 text-xs font-medium">
                </div>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Product
                        Image</label>
                    <?php if (isset($product['image_url'])): ?>
                        <div class="flex items-center gap-3 mb-3">
                            <img src="../<?= e($product['image_url']) ?>"
                                class="w-12 h-12 rounded-lg object-cover border border-gray-100">
                            <span class="text-[10px] text-gray-400 font-medium">Current image</span>
                            <input type="hidden" name="existing_image" value="<?= e($product['image_url']) ?>">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image"
                        class="w-full text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-pink-50 file:text-pink-600 hover:file:bg-pink-100 transition">
                </div>
                <div class="pt-2">
                    <label
                        class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3 text-center md:text-left">Options</label>
                    <div class="flex items-center gap-6">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" name="is_featured" value="1" <?= (isset($product['is_featured']) && $product['is_featured']) ? 'checked' : '' ?>
                                class="w-4 h-4 rounded border-gray-200 text-pink-500 focus:ring-pink-400">
                            <span
                                class="text-[11px] font-bold text-gray-600 group-hover:text-pink-400 transition">Featured</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Visibility
                        Status</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label
                            class="relative flex items-center justify-center p-3 rounded-xl cursor-pointer border-2 transition <?= (isset($product['status']) && $product['status'] === 'published') ? 'border-pink-200 bg-pink-50/30' : 'border-gray-50 hover:bg-gray-50' ?>">
                            <input type="radio" name="status" value="published" <?= (!isset($product['status']) || $product['status'] === 'published') ? 'checked' : '' ?> class="absolute opacity-0">
                            <span
                                class="text-[10px] font-bold <?= (isset($product['status']) && $product['status'] === 'published') ? 'text-pink-600' : 'text-gray-400' ?>">Published</span>
                        </label>
                        <label
                            class="relative flex items-center justify-center p-3 rounded-xl cursor-pointer border-2 transition <?= (isset($product['status']) && $product['status'] === 'draft') ? 'border-gray-200 bg-gray-50/50' : 'border-gray-50 hover:bg-gray-50' ?>">
                            <input type="radio" name="status" value="draft" <?= (isset($product['status']) && $product['status'] === 'draft') ? 'checked' : '' ?> class="absolute opacity-0">
                            <span
                                class="text-[10px] font-bold <?= (isset($product['status']) && $product['status'] === 'draft') ? 'text-gray-600' : 'text-gray-400' ?>">Draft</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Product
                    Description</label>
                <textarea name="description" rows="5" placeholder="Tell your customers about this product..."
                    class="w-full bg-gray-50/50 border-none rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-pink-100 text-xs font-medium leading-relaxed"><?= e($product['description'] ?? '') ?></textarea>
            </div>
            <div class="md:col-span-2 pt-2">
                <button type="submit"
                    class="w-full md:w-auto bg-pink-400 text-white px-12 py-3.5 rounded-xl font-bold hover:bg-pink-500 transition shadow-lg shadow-pink-100 text-sm">
                    <?= $action === 'add' ? 'Create Product' : 'Save Product Changes' ?>
                </button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>