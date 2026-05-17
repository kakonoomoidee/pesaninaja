<?php
ob_start();

$statusFlow = [
    'pending'   => ['next' => 'confirmed', 'label' => 'Confirm Order',  'color' => 'bg-blue-500 hover:bg-blue-400 text-white'],
    'confirmed' => ['next' => 'cooking',   'label' => 'Start Cooking',  'color' => 'bg-amber-500 hover:bg-amber-400 text-gray-900'],
    'cooking'   => ['next' => 'ready',     'label' => 'Mark as Ready',  'color' => 'bg-emerald-500 hover:bg-emerald-400 text-white'],
    'ready'     => ['next' => 'delivered',  'label' => 'Mark Delivered', 'color' => 'bg-violet-500 hover:bg-violet-400 text-white'],
];

$statusLabels = [
    'pending'   => ['bg' => 'bg-yellow-500/10', 'text' => 'text-yellow-400', 'border' => 'border-yellow-500/20'],
    'confirmed' => ['bg' => 'bg-blue-500/10',   'text' => 'text-blue-400',   'border' => 'border-blue-500/20'],
    'cooking'   => ['bg' => 'bg-amber-500/10',   'text' => 'text-amber-400',  'border' => 'border-amber-500/20'],
    'ready'     => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-400','border' => 'border-emerald-500/20'],
    'delivered' => ['bg' => 'bg-green-500/10',   'text' => 'text-green-400',  'border' => 'border-green-500/20'],
    'cancelled' => ['bg' => 'bg-red-500/10',     'text' => 'text-red-400',    'border' => 'border-red-500/20'],
];

$currentStatusStyle = $statusLabels[$order['status']] ?? $statusLabels['pending'];
?>

<a href="<?= BASE_URL ?>/admin/orders" class="inline-flex items-center gap-2 text-gray-400 hover:text-white text-sm font-medium mb-6 transition-colors">
    <?= renderIcon('arrow-left', 'w-4 h-4') ?> Back to Orders
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Items & Actions -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Items -->
        <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Items Ordered</h2>
            <div class="space-y-3">
                <?php foreach ($orderItems as $item): ?>
                <div class="flex items-center justify-between py-3 border-b border-gray-700/30 last:border-0">
                    <div class="flex items-center gap-3">
                        <span class="bg-amber-500/10 text-amber-400 font-bold text-sm w-8 h-8 rounded-lg flex items-center justify-center"><?= $item['quantity'] ?>x</span>
                        <div>
                            <p class="text-white font-medium"><?= sanitize($item['menu_name']) ?></p>
                            <p class="text-sm text-gray-500"><?= formatCurrency($item['menu_price']) ?> each</p>
                        </div>
                    </div>
                    <span class="text-white font-semibold"><?= formatCurrency($item['subtotal']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Order Status Actions -->
        <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-bold text-white">Order Status</h2>
                <span class="<?= $currentStatusStyle['bg'] ?> <?= $currentStatusStyle['text'] ?> <?= $currentStatusStyle['border'] ?> border text-sm font-bold px-4 py-1.5 rounded-full">
                    <?= ucfirst($order['status']) ?>
                </span>
            </div>

            <?php if (isset($statusFlow[$order['status']])): ?>
                <?php $nextAction = $statusFlow[$order['status']]; ?>
                <div class="flex flex-wrap gap-3">
                    <form action="<?= BASE_URL ?>/admin/orders/status/<?= $order['id'] ?>" method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="status" value="<?= $nextAction['next'] ?>">
                        <button type="submit" class="px-5 py-3 <?= $nextAction['color'] ?> font-bold rounded-xl transition-all hover:scale-105 active:scale-95 flex items-center gap-2 shadow-lg">
                            <?= renderIcon('check', 'w-5 h-5') ?>
                            <?= $nextAction['label'] ?>
                        </button>
                    </form>

                    <?php if ($order['status'] !== 'cancelled'): ?>
                    <form action="<?= BASE_URL ?>/admin/orders/status/<?= $order['id'] ?>" method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="px-5 py-3 bg-red-500/10 hover:bg-red-500/20 text-red-400 font-bold rounded-xl border border-red-500/20 transition-all flex items-center gap-2" onclick="return confirm('Cancel this order?')">
                            <?= renderIcon('x-circle', 'w-5 h-5') ?>
                            Cancel Order
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-sm">This order has reached its final status.</p>
            <?php endif; ?>
        </div>

        <!-- Payment Proof -->
        <?php if ($order['payment_proof']): ?>
        <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                Payment Proof
                <?php
                $paymentStatusColors = [
                    'unpaid'   => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                    'uploaded' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                    'verified' => 'bg-green-500/10 text-green-400 border-green-500/20',
                    'rejected' => 'bg-red-500/10 text-red-400 border-red-500/20',
                ];
                ?>
                <span class="<?= $paymentStatusColors[$order['payment_status']] ?> border text-xs font-bold px-3 py-1 rounded-full"><?= ucfirst($order['payment_status']) ?></span>
            </h2>

            <img src="<?= PAYMENT_UPLOAD_URL . $order['payment_proof'] ?>" alt="Payment proof" class="max-w-full max-h-96 rounded-xl border border-gray-700/50 mb-4">

            <?php if ($order['payment_status'] === 'uploaded'): ?>
            <div class="flex items-center gap-3">
                <form action="<?= BASE_URL ?>/admin/orders/verify/<?= $order['id'] ?>" method="POST" class="inline">
                    <?= csrfField() ?>
                    <button type="submit" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-400 text-white font-bold rounded-xl transition-all hover:scale-105 active:scale-95 flex items-center gap-2">
                        <?= renderIcon('check-circle', 'w-5 h-5') ?>
                        Verify Payment
                    </button>
                </form>
                <form action="<?= BASE_URL ?>/admin/orders/reject/<?= $order['id'] ?>" method="POST" class="inline">
                    <?= csrfField() ?>
                    <button type="submit" class="px-5 py-2.5 bg-red-500/10 hover:bg-red-500/20 text-red-400 font-bold rounded-xl border border-red-500/20 transition-all flex items-center gap-2">
                        <?= renderIcon('x-circle', 'w-5 h-5') ?>
                        Reject
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="bg-yellow-500/5 border border-yellow-500/20 rounded-2xl p-6 flex items-center gap-3">
            <?= renderIcon('warning', 'w-6 h-6 text-yellow-400') ?>
            <span class="text-yellow-400 font-medium">Customer has not uploaded payment proof yet.</span>
        </div>
        <?php endif; ?>
    </div>

    <!-- Order Summary Sidebar -->
    <div class="lg:col-span-1">
        <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 sticky top-24 space-y-5">
            <h2 class="text-lg font-bold text-white">Order Details</h2>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Order Number</span>
                    <span class="text-white font-medium"><?= sanitize($order['order_number']) ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Date</span>
                    <span class="text-white"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Customer</span>
                    <span class="text-white"><?= sanitize($order['user_full_name'] ?? $order['customer_name']) ?></span>
                </div>
            </div>

            <div class="border-t border-gray-700/50 pt-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="text-white"><?= formatCurrency($order['total_amount']) ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Tax</span>
                    <span class="text-white"><?= formatCurrency($order['tax_amount']) ?></span>
                </div>
                <div class="border-t border-gray-700/50 pt-3 flex justify-between">
                    <span class="font-bold text-white">Grand Total</span>
                    <span class="font-bold text-amber-400 text-lg"><?= formatCurrency($order['grand_total']) ?></span>
                </div>
            </div>

            <?php if ($order['customer_phone'] || $order['customer_address']): ?>
            <div class="border-t border-gray-700/50 pt-4 space-y-2 text-sm">
                <p class="text-gray-500 font-semibold uppercase tracking-wider text-xs">Delivery Info</p>
                <p class="text-white"><?= sanitize($order['customer_name']) ?></p>
                <?php if ($order['customer_phone']): ?>
                <p class="text-gray-400 flex items-center gap-1"><?= renderIcon('phone', 'w-3 h-3') ?> <?= sanitize($order['customer_phone']) ?></p>
                <?php endif; ?>
                <?php if ($order['customer_address']): ?>
                <p class="text-gray-400 flex items-center gap-1"><?= renderIcon('location', 'w-3 h-3') ?> <?= sanitize($order['customer_address']) ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($order['notes']): ?>
            <div class="border-t border-gray-700/50 pt-4 text-sm">
                <p class="text-gray-500 font-semibold uppercase tracking-wider text-xs mb-1">Notes</p>
                <p class="text-gray-300"><?= sanitize($order['notes']) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/admin.php';
?>
