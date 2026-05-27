<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

// Simple Stats
$prod_count = $pdo->prepare("SELECT COUNT(*) FROM products WHERE shop_id = ?");
$prod_count->execute([SHOP_ID]);
$total_products = $prod_count->fetchColumn();

$order_count = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE shop_id = ?");
$order_count->execute([SHOP_ID]);
$total_orders = $order_count->fetchColumn();

$pending_orders = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE shop_id = ? AND status = 'pending'");
$pending_orders->execute([SHOP_ID]);
$pending_count = $pending_orders->fetchColumn();

$revenue = $pdo->prepare("SELECT SUM(total_amount) FROM orders WHERE shop_id = ? AND status != 'cancelled'");
$revenue->execute([SHOP_ID]);
$total_revenue = $revenue->fetchColumn() ?? 0;

include 'header.php';
?>

<header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 md:mb-10 gap-4">
    <div>
        <h2 class="text-xl md:text-2xl font-bold text-gray-900 leading-tight">Overview</h2>
        <p class="text-gray-400 mt-0.5 text-xs md:text-sm">Welcome back, <?= e($_SESSION['username']) ?></p>
    </div>
    <a href="../index.php" target="_blank"
        class="hidden md:flex bg-white border border-gray-100 px-5 py-2.5 rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition shadow-sm items-center gap-2 text-sm">
        <span>Visit Store</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
        </svg>
    </a>
</header>

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6 mb-8 md:mb-10">
    <div class="bg-white p-4 md:p-6 rounded-2xl shadow-sm border border-gray-50">
        <div class="flex items-center gap-3 mb-2 md:mb-3">
            <div class="p-2 bg-blue-50/50 rounded-xl text-blue-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Products</p>
        </div>
        <h4 class="text-xl md:text-2xl font-bold text-gray-900 ml-1"><?= $total_products ?></h4>
    </div>
    <div class="bg-white p-4 md:p-6 rounded-2xl shadow-sm border border-gray-50">
        <div class="flex items-center gap-3 mb-2 md:mb-3">
            <div class="p-2 bg-pink-50/50 rounded-xl text-pink-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Orders</p>
            <?php if ($pending_count > 0): ?>
                <span
                    class="bg-pink-100 text-pink-600 px-1.5 py-0.5 rounded-md text-[7px] font-bold uppercase tracking-wider ml-auto">New</span>
            <?php endif; ?>
        </div>
        <h4 class="text-xl md:text-2xl font-bold text-gray-900 ml-1"><?= $total_orders ?></h4>
    </div>
    <div class="bg-white p-4 md:p-6 rounded-2xl shadow-sm border border-gray-50">
        <div class="flex items-center gap-3 mb-2 md:mb-3">
            <div class="p-2 bg-green-50/50 rounded-xl text-green-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Revenue</p>
        </div>
        <h4 class="text-xl md:text-2xl font-bold text-gray-900 ml-1"><?= formatShortPrice($total_revenue) ?></h4>
    </div>
    <div class="bg-white p-4 md:p-6 rounded-2xl shadow-sm border border-gray-50">
        <div class="flex items-center gap-3 mb-2 md:mb-3">
            <div class="p-2 bg-purple-50/50 rounded-xl text-purple-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </div>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Visits</p>
        </div>
        <h4 class="text-xl md:text-2xl font-bold text-gray-900 ml-1">1.2k</h4>
    </div>
</div>

<!-- Quick Actions & Recent Orders -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-10">
    <div class="lg:col-span-2">
        <header class="flex justify-between items-center mb-5 md:mb-6">
            <h3 class="text-base md:text-lg font-bold text-gray-900">Recent Orders</h3>
            <a href="orders.php"
                class="text-pink-400 font-bold text-[10px] uppercase tracking-wider hover:underline">View All</a>
        </header>
        <div class="bg-white rounded-2xl border border-gray-50 overflow-hidden shadow-sm overflow-x-auto">
            <table class="w-full text-left min-w-[500px]">
                <thead class="bg-gray-50/30 border-b border-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase text-gray-400 tracking-widest">ID</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase text-gray-400 tracking-widest">Customer
                        </th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase text-gray-400 tracking-widest text-center">
                            Status</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase text-gray-400 tracking-widest text-right">
                            Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php
                    $recent = $pdo->prepare("SELECT * FROM orders WHERE shop_id = ? ORDER BY created_at DESC LIMIT 5");
                    $recent->execute([SHOP_ID]);
                    while ($o = $recent->fetch()):
                        $statusClass = match ($o['status']) {
                            'pending' => 'bg-amber-50 text-amber-600',
                            'completed' => 'bg-green-50 text-green-600',
                            'cancelled' => 'bg-red-50 text-red-600',
                            default => 'bg-blue-50 text-blue-600'
                        };
                        ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 font-bold text-gray-900 text-xs">#<?= $o['id'] ?></td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900 text-xs"><?= e($o['customer_name']) ?></div>
                                <div class="text-[9px] text-gray-400 mt-0.5 truncate max-w-[120px] font-medium">
                                    <?= e($o['customer_email']) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="<?= $statusClass ?> px-2 py-1 rounded-lg text-[9px] font-bold uppercase whitespace-nowrap"><?= $o['status'] ?></span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900 text-xs text-right">
                                <?= formatPrice($o['total_amount']) ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <h3 class="text-base md:text-lg font-bold text-gray-900">Quick Actions</h3>
        <div class="bg-white rounded-2xl p-6 border border-gray-50 shadow-sm space-y-3">
            <a href="products.php?action=add"
                class="flex items-center justify-between p-3.5 bg-gray-50/50 rounded-xl hover:bg-pink-50/50 group transition">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-white rounded-lg shadow-sm group-hover:text-pink-400"><svg class="w-4 h-4"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg></div>
                    <span class="font-bold text-gray-700 text-xs">Add New Product</span>
                </div>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <a href="carousel.php"
                class="flex items-center justify-between p-3.5 bg-gray-50/50 rounded-xl hover:bg-pink-50/50 group transition">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-white rounded-lg shadow-sm group-hover:text-pink-400"><svg class="w-4 h-4"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg></div>
                    <span class="font-bold text-gray-700 text-xs">Banner Settings</span>
                </div>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <a href="settings.php"
                class="flex items-center justify-between p-3.5 bg-gray-50/50 rounded-xl hover:bg-pink-50/50 group transition">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-white rounded-lg shadow-sm group-hover:text-pink-400"><svg class="w-4 h-4"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg></div>
                    <span class="font-bold text-gray-700 text-xs">Shop Info</span>
                </div>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>