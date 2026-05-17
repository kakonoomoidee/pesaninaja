<?php ob_start(); ?>

<div class="max-w-lg mx-auto px-4 py-20 text-center">
    <div class="w-20 h-20 bg-emerald-500/10 rounded-3xl flex items-center justify-center mx-auto mb-6">
        <?= renderIcon('check-circle', 'w-12 h-12 text-emerald-400') ?>
    </div>

    <h1 class="text-3xl font-black text-white mb-3">Order Placed Successfully!</h1>
    <p class="text-gray-400 mb-8">Your order has been received. Please upload your payment proof to proceed.</p>

    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="<?= BASE_URL ?>/orders" class="w-full sm:w-auto px-6 py-3 bg-amber-500 hover:bg-amber-400 text-gray-900 font-bold rounded-xl transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
            <?= renderIcon('clipboard', 'w-5 h-5') ?>
            View My Orders
        </a>
        <a href="<?= BASE_URL ?>/menu" class="w-full sm:w-auto px-6 py-3 bg-gray-800/50 text-gray-300 hover:text-white font-medium rounded-xl border border-gray-700/50 hover:border-gray-600 transition-all flex items-center justify-center gap-2">
            <?= renderIcon('menu-catalog', 'w-5 h-5') ?>
            Continue Shopping
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/main.php';
?>
