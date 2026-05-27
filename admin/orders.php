<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ? AND shop_id = ?");
    $stmt->execute([$new_status, $order_id, SHOP_ID]);
    $msg = "Order #$order_id status updated to $new_status";
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE shop_id = ? ORDER BY created_at DESC");
$stmt->execute([SHOP_ID]);
$orders = $stmt->fetchAll();

include 'header.php';
?>

<div class="flex justify-between items-center mb-10">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Manage Orders</h2>
</div>

<?php if ($msg): ?>
    <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-8 border border-green-100 font-medium text-sm"><?= e($msg) ?>
    </div>
<?php endif; ?>

<div class="space-y-4 md:space-y-6 pb-12">
    <?php foreach ($orders as $o): ?>
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div
                class="p-5 md:p-8 flex flex-col md:flex-row justify-between items-start md:items-center bg-gray-50/30 border-b border-gray-100 gap-4 md:gap-6">
                <div class="w-full md:w-auto">
                    <div class="flex items-center justify-between md:justify-start gap-3">
                        <span class="text-lg md:text-xl font-bold text-gray-900">Order #<?= $o['id'] ?></span>
                        <span
                            class="text-[10px] text-gray-400 font-bold uppercase tracking-wider"><?= date('M j, Y', strtotime($o['created_at'])) ?></span>
                    </div>
                    <p class="text-gray-500 mt-1 text-sm font-medium"><?= e($o['customer_name']) ?></p>
                    <p class="text-[10px] text-gray-400 truncate max-w-[200px]"><?= e($o['customer_email']) ?></p>
                </div>
                <div
                    class="flex items-center justify-between w-full md:w-auto gap-4 md:gap-6 border-t md:border-t-0 pt-4 md:pt-0">
                    <form method="POST" class="flex-grow md:flex-grow-0">
                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                        <select name="status" onchange="this.form.submit()"
                            class="w-full bg-white border border-gray-100 rounded-xl px-4 py-2 text-xs font-bold focus:ring-2 focus:ring-pink-100 outline-none shadow-sm">
                            <option value="pending" <?= $o['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="processing" <?= $o['status'] === 'processing' ? 'selected' : '' ?>>Processing
                            </option>
                            <option value="shipped" <?= $o['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                            <option value="completed" <?= $o['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="cancelled" <?= $o['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                    </form>
                    <div class="text-right whitespace-nowrap">
                        <div class="text-[9px] text-gray-400 uppercase font-bold tracking-[0.2em] mb-0.5">Total</div>
                        <div class="text-lg md:text-xl font-bold text-gray-900"><?= formatPrice($o['total_amount']) ?></div>
                    </div>
                </div>
            </div>
            <div class="p-5 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
                    <div>
                        <h4 class="text-[10px] font-bold uppercase text-gray-400 tracking-widest mb-3">Shipping Info</h4>
                        <div class="bg-gray-50/50 p-4 rounded-2xl border border-gray-100">
                            <p class="text-gray-600 text-xs leading-relaxed italic"><?= nl2br(e($o['customer_address'])) ?>
                            </p>
                            <?php if ($o['customer_phone']): ?>
                                <p class="text-gray-900 mt-3 font-bold text-xs flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    <?= e($o['customer_phone']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-[10px] font-bold uppercase text-gray-400 tracking-widest mb-3">Items</h4>
                        <div class="space-y-2">
                            <?php
                            $items_stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                            $items_stmt->execute([$o['id']]);
                            while ($item = $items_stmt->fetch()):
                                ?>
                                <div
                                    class="flex justify-between items-center text-xs py-2.5 border-b border-gray-50 last:border-0">
                                    <span class="text-gray-700 font-bold"><?= e($item['name']) ?> <span
                                            class="text-gray-300 ml-1 font-normal font-sans tracking-tight">x<?= $item['quantity'] ?></span></span>
                                    <span
                                        class="font-bold text-gray-900"><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>