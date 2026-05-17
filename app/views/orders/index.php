<?php ob_start(); ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-black text-white mb-8 flex items-center gap-3">
        <?= renderIcon('clipboard', 'w-8 h-8 text-amber-400') ?>
        My Orders
    </h1>

    <?php if (!empty($orders)): ?>
    <div class="space-y-4">
        <?php foreach ($orders as $order): ?>
        <?php
            $statusColors = [
                'pending'   => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                'confirmed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                'cooking'   => 'bg-orange-500/10 text-orange-400 border-orange-500/20',
                'ready'     => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                'delivered' => 'bg-green-500/10 text-green-400 border-green-500/20',
                'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
            ];
            $statusColor = $statusColors[$order['status']] ?? $statusColors['pending'];
        ?>
        <a href="<?= BASE_URL ?>/orders/<?= $order['id'] ?>" id="order-<?= $order['id'] ?>"
           class="block bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 hover:border-gray-600/50 transition-all group">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <h3 class="text-lg font-bold text-white group-hover:text-amber-400 transition-colors">#<?= sanitize($order['order_number']) ?></h3>
                        <span class="<?= $statusColor ?> border text-xs font-bold px-3 py-1 rounded-full"><?= ucfirst($order['status']) ?></span>
                    </div>
                    <p class="text-sm text-gray-500">
                        <?= date('d M Y, H:i', strtotime($order['created_at'])) ?>
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Total</p>
                        <p class="text-xl font-bold text-amber-400"><?= formatCurrency($order['grand_total']) ?></p>
                    </div>
                    <span class="text-gray-600 group-hover:text-gray-400 transition-colors">
                        <?= renderIcon('chevron-right', 'w-5 h-5') ?>
                    </span>
                </div>
            </div>

            <?php if ($order['payment_status'] === 'unpaid'): ?>
            <div class="mt-4 flex items-center gap-2 text-yellow-400 text-sm">
                <?= renderIcon('warning', 'w-4 h-4') ?>
                <span class="font-medium">Payment proof required</span>
            </div>
            <?php elseif ($order['payment_status'] === 'rejected'): ?>
            <div class="mt-4 flex items-center gap-2 text-red-400 text-sm">
                <?= renderIcon('x-circle', 'w-4 h-4') ?>
                <span class="font-medium">Payment rejected - Please re-upload</span>
            </div>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-20">
        <div class="w-24 h-24 bg-gray-800/50 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <?= renderIcon('clipboard', 'w-12 h-12 text-gray-600') ?>
        </div>
        <h3 class="text-xl font-bold text-gray-400 mb-2">No orders yet</h3>
        <p class="text-gray-600 mb-6">Start by browsing our menu and placing your first order!</p>
        <a href="<?= BASE_URL ?>/menu" class="inline-flex items-center gap-2 px-6 py-3 bg-amber-500 hover:bg-amber-400 text-gray-900 font-bold rounded-xl transition-all hover:scale-105">
            <?= renderIcon('menu-catalog', 'w-5 h-5') ?>
            Browse Menu
        </a>
    </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/main.php';
?>
