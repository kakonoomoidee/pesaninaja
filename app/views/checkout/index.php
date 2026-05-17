<?php ob_start(); ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center gap-3 mb-8">
        <a href="<?= BASE_URL ?>/cart" class="text-gray-400 hover:text-white transition-colors">
            <?= renderIcon('arrow-left', 'w-5 h-5') ?>
        </a>
        <h1 class="text-3xl font-black text-white">Checkout</h1>
    </div>

    <form action="<?= BASE_URL ?>/checkout" method="POST" id="checkout-form">
        <?= csrfField() ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Delivery Information -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                        <?= renderIcon('user', 'w-5 h-5 text-amber-400') ?>
                        Delivery Information
                    </h2>

                    <div class="space-y-5">
                        <div>
                            <label for="customer_name" class="block text-sm font-semibold text-gray-300 mb-2">Full Name *</label>
                            <input type="text" id="customer_name" name="customer_name" required
                                   class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                   placeholder="Enter your full name"
                                   value="<?= sanitize($user['full_name'] ?? '') ?>">
                            <p class="text-xs text-gray-600 mt-1">Name of the person receiving the order.</p>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="customer_phone" class="block text-sm font-semibold text-gray-300 mb-2">Phone Number</label>
                                <input type="tel" id="customer_phone" name="customer_phone"
                                       class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                       placeholder="e.g., 081234567890"
                                       value="<?= sanitize($user['phone'] ?? '') ?>">
                                <p class="text-xs text-gray-600 mt-1">Active number for delivery contact.</p>
                            </div>
                            <div>
                                <label for="notes" class="block text-sm font-semibold text-gray-300 mb-2">Order Notes</label>
                                <input type="text" id="notes" name="notes"
                                       class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                       placeholder="e.g., Extra spicy, no onion">
                                <p class="text-xs text-gray-600 mt-1">Special instructions for the kitchen.</p>
                            </div>
                        </div>
                        <div>
                            <label for="customer_address" class="block text-sm font-semibold text-gray-300 mb-2">Delivery Address</label>
                            <textarea id="customer_address" name="customer_address" rows="3"
                                      class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all resize-none"
                                      placeholder="e.g., Jl. Sudirman No. 123, RT 01/RW 02, Jakarta Selatan"><?= sanitize($user['address'] ?? '') ?></textarea>
                            <p class="text-xs text-gray-600 mt-1">Complete address including building name, floor, or nearby landmark.</p>
                        </div>
                    </div>
                </div>

                <!-- Order Items Review -->
                <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                        <?= renderIcon('clipboard', 'w-5 h-5 text-amber-400') ?>
                        Order Items
                    </h2>

                    <div class="space-y-3">
                        <?php foreach ($cartItems as $item): ?>
                        <div class="flex items-center justify-between py-3 border-b border-gray-700/30 last:border-0">
                            <div class="flex items-center gap-3">
                                <span class="bg-amber-500/10 text-amber-400 font-bold text-sm w-8 h-8 rounded-lg flex items-center justify-center"><?= $item['quantity'] ?>x</span>
                                <span class="text-gray-300"><?= sanitize($item['name']) ?></span>
                            </div>
                            <span class="text-white font-medium"><?= formatCurrency($item['subtotal']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="lg:col-span-1">
                <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-white mb-5">Payment Summary</h2>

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
                                <span class="text-lg font-bold text-white">Grand Total</span>
                                <span class="text-lg font-bold text-amber-400"><?= formatCurrency($grandTotal) ?></span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="place-order"
                            class="block w-full py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-gray-900 font-bold rounded-xl text-center shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]">
                        Place Order
                    </button>

                    <p class="text-xs text-gray-600 text-center mt-4">By placing your order, you agree to pay the total amount shown above.</p>
                </div>
            </div>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/main.php';
?>
