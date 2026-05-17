<?php ob_start(); ?>

<!-- Filters -->
<div class="flex flex-wrap items-center gap-3 mb-6">
    <span class="text-sm text-gray-500 font-medium">Filter:</span>
    <?php
    $statuses = [null => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'cooking' => 'Cooking', 'ready' => 'Ready', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
    foreach ($statuses as $val => $label):
    ?>
    <a href="<?= BASE_URL ?>/admin/orders<?= $val ? '?status=' . $val : '' ?>"
       class="px-4 py-2 rounded-lg text-sm font-semibold transition-all <?= ($statusFilter ?? null) === $val ? 'bg-amber-500 text-gray-900' : 'bg-gray-800/50 text-gray-400 hover:text-white border border-gray-700/50' ?>">
        <?= $label ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl overflow-hidden">
    <?php if (!empty($orders)): ?>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-500 border-b border-gray-700/50 bg-gray-800/30">
                    <th class="px-6 py-4 font-semibold">Order</th>
                    <th class="px-6 py-4 font-semibold">Customer</th>
                    <th class="px-6 py-4 font-semibold">Total</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold">Payment</th>
                    <th class="px-6 py-4 font-semibold">Date</th>
                    <th class="px-6 py-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700/30">
                <?php foreach ($orders as $order): ?>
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
                <tr class="hover:bg-gray-800/30 transition-colors">
                    <td class="px-6 py-4 font-medium text-white">#<?= sanitize($order['order_number']) ?></td>
                    <td class="px-6 py-4 text-gray-400"><?= sanitize($order['user_full_name']) ?></td>
                    <td class="px-6 py-4 text-amber-400 font-semibold"><?= formatCurrency($order['grand_total']) ?></td>
                    <td class="px-6 py-4"><span class="<?= $statusColors[$order['status']] ?> text-xs font-bold px-2.5 py-1 rounded-full"><?= ucfirst($order['status']) ?></span></td>
                    <td class="px-6 py-4"><span class="<?= $paymentColors[$order['payment_status']] ?> text-xs font-semibold"><?= ucfirst($order['payment_status']) ?></span></td>
                    <td class="px-6 py-4 text-gray-500"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></td>
                    <td class="px-6 py-4 text-right">
                        <a href="<?= BASE_URL ?>/admin/orders/<?= $order['id'] ?>" class="p-2 rounded-lg text-gray-500 hover:text-amber-400 hover:bg-amber-500/10 transition-all inline-flex" title="View Details">
                            <?= renderIcon('eye', 'w-5 h-5') ?>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-16">
        <div class="w-16 h-16 bg-gray-800/50 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <?= renderIcon('clipboard', 'w-8 h-8 text-gray-600') ?>
        </div>
        <p class="text-gray-400 font-medium">No orders found.</p>
    </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/admin.php';
?>
