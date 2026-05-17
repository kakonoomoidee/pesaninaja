<?php ob_start(); ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center gap-3 mb-8">
        <a href="<?= BASE_URL ?>/menu" class="text-gray-400 hover:text-white transition-colors">
            <?= renderIcon('arrow-left', 'w-5 h-5') ?>
        </a>
        <h1 class="text-3xl font-black text-white">Shopping Cart</h1>
        <?php if (!empty($cartItems)): ?>
        <span class="bg-amber-500/10 text-amber-400 text-sm font-bold px-3 py-1 rounded-full"><?= $cartCount ?> items</span>
        <?php endif; ?>
    </div>

    <?php if (!empty($cartItems)): ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4">
            <?php foreach ($cartItems as $item): ?>
            <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-5 flex gap-4 group hover:border-gray-600/50 transition-colors">
                <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0">
                    <img src="<?= getMenuImageUrl($item['image'] ?? null) ?>" alt="<?= sanitize($item['name']) ?>" class="w-full h-full object-cover">
                </div>

                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-white text-lg truncate"><?= sanitize($item['name']) ?></h3>
                    <p class="text-amber-400 font-semibold mt-1"><?= formatCurrency($item['price']) ?></p>

                    <div class="flex items-center justify-between mt-3">
                        <div class="flex items-center gap-1">
                            <!-- Decrease -->
                            <form action="<?= BASE_URL ?>/cart/update" method="POST" class="inline">
                                <?= csrfField() ?>
                                <input type="hidden" name="cart_item_id" value="<?= $item['id'] ?>">
                                <input type="hidden" name="quantity" value="<?= $item['quantity'] - 1 ?>">
                                <button type="submit" class="w-9 h-9 rounded-lg bg-gray-700/50 hover:bg-gray-700 text-gray-400 hover:text-white flex items-center justify-center transition-all">
                                    <?= renderIcon('minus', 'w-4 h-4') ?>
                                </button>
                            </form>

                            <span class="w-12 text-center font-bold text-white text-lg"><?= $item['quantity'] ?></span>

                            <!-- Increase -->
                            <form action="<?= BASE_URL ?>/cart/update" method="POST" class="inline">
                                <?= csrfField() ?>
                                <input type="hidden" name="cart_item_id" value="<?= $item['id'] ?>">
                                <input type="hidden" name="quantity" value="<?= $item['quantity'] + 1 ?>">
                                <button type="submit" class="w-9 h-9 rounded-lg bg-gray-700/50 hover:bg-gray-700 text-gray-400 hover:text-white flex items-center justify-center transition-all">
                                    <?= renderIcon('plus', 'w-4 h-4') ?>
                                </button>
                            </form>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="font-bold text-white"><?= formatCurrency($item['subtotal']) ?></span>
                            <form action="<?= BASE_URL ?>/cart/remove" method="POST" class="inline">
                                <?= csrfField() ?>
                                <input type="hidden" name="cart_item_id" value="<?= $item['id'] ?>">
                                <button type="submit" class="text-gray-600 hover:text-red-400 transition-colors" title="Remove item">
                                    <?= renderIcon('trash', 'w-5 h-5') ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 sticky top-24">
                <h2 class="text-xl font-bold text-white mb-5">Order Summary</h2>

                <div class="space-y-3 mb-5">
                    <div class="flex justify-between text-gray-400">
                        <span>Subtotal</span>
                        <span class="text-white font-medium"><?= formatCurrency($cartTotal) ?></span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Tax (<?= (TAX_RATE * 100) ?>%)</span>
                        <span class="text-white font-medium"><?= formatCurrency($taxAmount) ?></span>
                    </div>
                    <div class="border-t border-gray-700/50 pt-3">
                        <div class="flex justify-between">
                            <span class="text-lg font-bold text-white">Total</span>
                            <span class="text-lg font-bold text-amber-400"><?= formatCurrency($grandTotal) ?></span>
                        </div>
                    </div>
                </div>

                <a href="<?= BASE_URL ?>/checkout" id="proceed-checkout"
                   class="block w-full py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-gray-900 font-bold rounded-xl text-center shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]">
                    Proceed to Checkout
                </a>

                <a href="<?= BASE_URL ?>/menu" class="block w-full mt-3 py-3 text-center text-gray-400 hover:text-white text-sm font-medium transition-colors">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="text-center py-20">
        <div class="w-24 h-24 bg-gray-800/50 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <?= renderIcon('cart', 'w-12 h-12 text-gray-600') ?>
        </div>
        <h3 class="text-xl font-bold text-gray-400 mb-2">Your cart is empty</h3>
        <p class="text-gray-600 mb-6">Browse our menu and add some delicious items!</p>
        <a href="<?= BASE_URL ?>/menu" class="inline-flex items-center gap-2 px-6 py-3 bg-amber-500 hover:bg-amber-400 text-gray-900 font-bold rounded-xl transition-all hover:scale-105 active:scale-95">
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
