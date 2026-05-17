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
        <input type="hidden" id="delivery_mode" name="delivery_mode" value="main">
        <input type="hidden" id="selected_address_id" name="address_id" value="">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Delivery Information -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
                    <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                        <?= renderIcon('location', 'w-5 h-5 text-amber-400') ?>
                        Delivery Address
                    </h2>

                    <!-- Delivery Mode Tabs -->
                    <div class="flex flex-wrap gap-2 mb-6" id="delivery-tabs">
                        <button type="button" class="delivery-tab active-tab px-4 py-2.5 rounded-xl text-sm font-bold border transition-all duration-200 bg-amber-500 text-gray-900 border-amber-500" data-mode="main">
                            Main Address
                        </button>
                        <?php if (!empty($savedAddresses)): ?>
                        <button type="button" class="delivery-tab px-4 py-2.5 rounded-xl text-sm font-bold border transition-all duration-200 bg-gray-900/50 text-gray-400 border-gray-700/50 hover:border-gray-600" data-mode="saved">
                            Saved Addresses (<?= count($savedAddresses) ?>)
                        </button>
                        <?php endif; ?>
                        <button type="button" class="delivery-tab px-4 py-2.5 rounded-xl text-sm font-bold border transition-all duration-200 bg-gray-900/50 text-gray-400 border-gray-700/50 hover:border-gray-600" data-mode="manual">
                            Other Address
                        </button>
                    </div>

                    <!-- Panel A: Main Address -->
                    <div id="panel-main" class="delivery-panel">
                        <?php if ($mainAddress): ?>
                        <div class="bg-gray-900/30 border border-gray-700/30 rounded-xl p-5">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="bg-amber-500/10 text-amber-400 text-xs font-bold px-3 py-1 rounded-full border border-amber-500/20"><?= sanitize($mainAddress['label']) ?></span>
                                <span class="bg-emerald-500/10 text-emerald-400 text-xs font-bold px-2 py-0.5 rounded-full border border-emerald-500/20">Main</span>
                            </div>
                            <p class="text-white font-semibold"><?= sanitize($mainAddress['recipient_name']) ?></p>
                            <?php if ($mainAddress['phone']): ?>
                            <p class="text-sm text-gray-400 mt-1"><?= sanitize($mainAddress['phone']) ?></p>
                            <?php endif; ?>
                            <p class="text-sm text-gray-300 mt-2"><?= sanitize($mainAddress['full_address']) ?></p>
                        </div>
                        <?php else: ?>
                        <div class="bg-gray-900/30 border border-gray-700/30 rounded-xl p-5">
                            <p class="text-white font-semibold"><?= sanitize($user['full_name'] ?? '') ?></p>
                            <?php if ($user['phone']): ?>
                            <p class="text-sm text-gray-400 mt-1"><?= sanitize($user['phone']) ?></p>
                            <?php endif; ?>
                            <p class="text-sm text-gray-300 mt-2"><?= sanitize($user['address'] ?? 'No address saved') ?></p>
                            <p class="text-xs text-gray-600 mt-3">You can save and manage addresses in your <a href="<?= BASE_URL ?>/profile" class="text-amber-400 hover:text-amber-300 underline">Profile</a>.</p>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Panel B: Saved Addresses -->
                    <?php if (!empty($savedAddresses)): ?>
                    <div id="panel-saved" class="delivery-panel hidden">
                        <div class="space-y-3">
                            <?php foreach ($savedAddresses as $sAddr): ?>
                            <label class="saved-address-option block bg-gray-900/30 border border-gray-700/30 rounded-xl p-4 cursor-pointer hover:border-amber-500/30 transition-all" data-addr-id="<?= $sAddr['id'] ?>">
                                <div class="flex items-start gap-3">
                                    <input type="radio" name="address_selection" value="<?= $sAddr['id'] ?>" class="mt-1 accent-amber-500"
                                           <?= $sAddr['is_main'] ? 'checked' : '' ?>>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-sm font-bold text-amber-400"><?= sanitize($sAddr['label']) ?></span>
                                            <?php if ($sAddr['is_main']): ?>
                                            <span class="bg-emerald-500/10 text-emerald-400 text-xs font-bold px-2 py-0.5 rounded-full border border-emerald-500/20">Main</span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-sm text-white font-medium"><?= sanitize($sAddr['recipient_name']) ?></p>
                                        <?php if ($sAddr['phone']): ?>
                                        <p class="text-xs text-gray-500"><?= sanitize($sAddr['phone']) ?></p>
                                        <?php endif; ?>
                                        <p class="text-xs text-gray-400 mt-1"><?= sanitize($sAddr['full_address']) ?></p>
                                    </div>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Panel C: Manual Input -->
                    <div id="panel-manual" class="delivery-panel hidden">
                        <div class="space-y-5">
                            <div>
                                <label for="customer_name" class="block text-sm font-semibold text-gray-300 mb-2">Recipient Name *</label>
                                <input type="text" id="customer_name" name="customer_name"
                                       class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                       placeholder="Full name of the person receiving the order">
                            </div>
                            <div>
                                <label for="customer_phone" class="block text-sm font-semibold text-gray-300 mb-2">Phone Number</label>
                                <input type="tel" id="customer_phone" name="customer_phone"
                                       class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                       placeholder="e.g., 081234567890">
                            </div>
                            <div>
                                <label for="customer_address" class="block text-sm font-semibold text-gray-300 mb-2">Delivery Address *</label>
                                <textarea id="customer_address" name="customer_address" rows="3"
                                          class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all resize-none"
                                          placeholder="Complete street address, building name, floor, landmark"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
                    <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <?= renderIcon('clipboard', 'w-5 h-5 text-amber-400') ?>
                        Order Notes
                    </h2>
                    <input type="text" id="notes" name="notes"
                           class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                           placeholder="e.g., Extra spicy, no onion, ring the bell">
                    <p class="text-xs text-gray-600 mt-1">Special instructions for the kitchen or delivery.</p>
                </div>

                <!-- Order Items Review -->
                <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
                    <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <?= renderIcon('cart', 'w-5 h-5 text-amber-400') ?>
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
