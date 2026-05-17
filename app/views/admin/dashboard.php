<?php ob_start(); ?>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 hover:border-amber-500/20 transition-colors">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-amber-500/10 rounded-xl flex items-center justify-center">
                <?= renderIcon('clipboard', 'w-6 h-6 text-amber-400') ?>
            </div>
        </div>
        <p class="text-3xl font-black text-white mb-1"><?= $stats['total_orders'] ?></p>
        <p class="text-sm text-gray-500">Total Orders</p>
    </div>

    <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 hover:border-emerald-500/20 transition-colors">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                <?= renderIcon('currency', 'w-6 h-6 text-emerald-400') ?>
            </div>
        </div>
        <p class="text-3xl font-black text-white mb-1"><?= formatCurrency($stats['total_revenue']) ?></p>
        <p class="text-sm text-gray-500">Total Revenue</p>
    </div>

    <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 hover:border-orange-500/20 transition-colors">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-orange-500/10 rounded-xl flex items-center justify-center">
                <?= renderIcon('clock', 'w-6 h-6 text-orange-400') ?>
            </div>
        </div>
        <p class="text-3xl font-black text-white mb-1"><?= $stats['pending_orders'] ?></p>
        <p class="text-sm text-gray-500">Pending Orders</p>
    </div>

    <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 hover:border-violet-500/20 transition-colors">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-violet-500/10 rounded-xl flex items-center justify-center">
                <?= renderIcon('fire', 'w-6 h-6 text-violet-400') ?>
            </div>
        </div>
        <p class="text-3xl font-black text-white mb-1"><?= $stats['today_orders'] ?></p>
        <p class="text-sm text-gray-500">Today's Orders</p>
    </div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
    <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center">
            <?= renderIcon('tag', 'w-6 h-6 text-blue-400') ?>
        </div>
        <div>
            <p class="text-2xl font-black text-white"><?= $stats['total_menus'] ?></p>
            <p class="text-sm text-gray-500">Menu Items</p>
        </div>
    </div>
    <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-pink-500/10 rounded-xl flex items-center justify-center">
            <?= renderIcon('users', 'w-6 h-6 text-pink-400') ?>
        </div>
        <div>
            <p class="text-2xl font-black text-white"><?= $stats['total_customers'] ?></p>
            <p class="text-sm text-gray-500">Registered Customers</p>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-white">Recent Orders</h2>
        <a href="<?= BASE_URL ?>/admin/orders" class="text-amber-400 hover:text-amber-300 text-sm font-semibold flex items-center gap-1 transition-colors">
            View All <?= renderIcon('chevron-right', 'w-4 h-4') ?>
        </a>
    </div>

    <?php if (!empty($recentOrders)): ?>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-500 border-b border-gray-700/50">
                    <th class="pb-3 font-semibold">Order</th>
                    <th class="pb-3 font-semibold">Customer</th>
                    <th class="pb-3 font-semibold">Total</th>
                    <th class="pb-3 font-semibold">Status</th>
                    <th class="pb-3 font-semibold">Payment</th>
                    <th class="pb-3 font-semibold">Date</th>
                    <th class="pb-3 font-semibold"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700/30">
                <?php foreach ($recentOrders as $order): ?>
                <?php
                    $statusColors = [
                        'pending'   => 'bg-yellow-500/10 text-yellow-400',
                        'confirmed' => 'bg-blue-500/10 text-blue-400',
                        'cooking'   => 'bg-orange-500/10 text-orange-400',
                        'ready'     => 'bg-emerald-500/10 text-emerald-400',
                        'delivered' => 'bg-green-500/10 text-green-400',
                        'cancelled' => 'bg-red-500/10 text-red-400',
                    ];
                    $paymentColors = [
                        'unpaid'   => 'text-yellow-400',
                        'uploaded' => 'text-blue-400',
                        'verified' => 'text-green-400',
                        'rejected' => 'text-red-400',
                    ];
                ?>
                <tr class="hover:bg-gray-800/30">
                    <td class="py-4 font-medium text-white">#<?= sanitize($order['order_number']) ?></td>
                    <td class="py-4 text-gray-400"><?= sanitize($order['user_full_name']) ?></td>
                    <td class="py-4 text-amber-400 font-semibold"><?= formatCurrency($order['grand_total']) ?></td>
                    <td class="py-4"><span class="<?= $statusColors[$order['status']] ?> text-xs font-bold px-2.5 py-1 rounded-full"><?= ucfirst($order['status']) ?></span></td>
                    <td class="py-4"><span class="<?= $paymentColors[$order['payment_status']] ?> text-xs font-semibold"><?= ucfirst($order['payment_status']) ?></span></td>
                    <td class="py-4 text-gray-500"><?= date('d M, H:i', strtotime($order['created_at'])) ?></td>
                    <td class="py-4">
                        <a href="<?= BASE_URL ?>/admin/orders/<?= $order['id'] ?>" class="text-gray-500 hover:text-amber-400 transition-colors"><?= renderIcon('eye', 'w-5 h-5') ?></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <p class="text-gray-500 text-center py-8">No orders yet.</p>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/admin.php';
?>
