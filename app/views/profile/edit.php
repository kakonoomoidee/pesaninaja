<?php ob_start(); ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-black text-white mb-8">My Profile</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Personal Information -->
        <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
            <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                <?= renderIcon('user', 'w-5 h-5 text-amber-400') ?>
                Personal Information
            </h2>

            <form action="<?= BASE_URL ?>/profile/update" method="POST" id="profile-form">
                <?= csrfField() ?>

                <div class="space-y-5">
                    <div>
                        <label for="full_name" class="block text-sm font-semibold text-gray-300 mb-2">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required
                               class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                               value="<?= sanitize($user['full_name'] ?? '') ?>">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" required
                               class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                               value="<?= sanitize($user['email'] ?? '') ?>">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-300 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                               class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                               placeholder="081234567890"
                               value="<?= sanitize($user['phone'] ?? '') ?>">
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-300 mb-2">Main Address</label>
                        <textarea id="address" name="address" rows="2"
                                  class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all resize-none"
                                  placeholder="Your primary delivery address"><?= sanitize($user['address'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="border-t border-gray-700/50 mt-6 pt-6">
                    <h3 class="text-sm font-bold text-gray-300 mb-4">Change Password (optional)</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="new_password" class="block text-sm font-semibold text-gray-300 mb-2">New Password</label>
                            <div class="relative">
                                <input type="password" id="new_password" name="new_password"
                                       class="w-full px-4 pr-12 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                       placeholder="Min. 6 characters">
                                <button type="button" class="password-toggle absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300 transition-colors" data-target="new_password">
                                    <span class="icon-eye"><?= renderIcon('eye', 'w-5 h-5') ?></span>
                                    <span class="icon-eye-off hidden"><?= renderIcon('eye-off', 'w-5 h-5') ?></span>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="confirm_new_password" class="block text-sm font-semibold text-gray-300 mb-2">Confirm Password</label>
                            <div class="relative">
                                <input type="password" id="confirm_new_password" name="confirm_new_password"
                                       class="w-full px-4 pr-12 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                       placeholder="Repeat new password">
                                <button type="button" class="password-toggle absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300 transition-colors" data-target="confirm_new_password">
                                    <span class="icon-eye"><?= renderIcon('eye', 'w-5 h-5') ?></span>
                                    <span class="icon-eye-off hidden"><?= renderIcon('eye-off', 'w-5 h-5') ?></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="mt-6 w-full py-3 bg-amber-500 hover:bg-amber-400 text-gray-900 font-bold rounded-xl transition-all hover:scale-[1.02] active:scale-[0.98] shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2">
                    <?= renderIcon('check', 'w-5 h-5') ?>
                    Save Changes
                </button>
            </form>
        </div>

        <!-- Saved Addresses -->
        <div class="space-y-6">
            <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
                <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                    <?= renderIcon('location', 'w-5 h-5 text-amber-400') ?>
                    Saved Addresses
                </h2>

                <?php if (empty($addresses)): ?>
                <p class="text-gray-500 text-sm">No saved addresses yet. Add one below.</p>
                <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($addresses as $addr): ?>
                    <div class="bg-gray-900/30 border border-gray-700/30 rounded-xl p-4 group hover:border-gray-600/50 transition-all">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-amber-400"><?= sanitize($addr['label']) ?></span>
                                <?php if ($addr['is_main']): ?>
                                <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-xs font-bold px-2 py-0.5 rounded-full">Main</span>
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <?php if (!$addr['is_main']): ?>
                                <form action="<?= BASE_URL ?>/profile/address/main/<?= $addr['id'] ?>" method="POST" class="inline">
                                    <?= csrfField() ?>
                                    <button type="submit" class="p-1.5 text-gray-500 hover:text-emerald-400 transition-colors" title="Set as main">
                                        <?= renderIcon('check-circle', 'w-4 h-4') ?>
                                    </button>
                                </form>
                                <?php endif; ?>
                                <form action="<?= BASE_URL ?>/profile/address/delete/<?= $addr['id'] ?>" method="POST" class="inline" data-confirm="Delete this address?">
                                    <?= csrfField() ?>
                                    <button type="submit" class="p-1.5 text-gray-500 hover:text-red-400 transition-colors" title="Delete">
                                        <?= renderIcon('trash', 'w-4 h-4') ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <p class="text-sm text-white font-medium"><?= sanitize($addr['recipient_name']) ?></p>
                        <?php if ($addr['phone']): ?>
                        <p class="text-xs text-gray-500"><?= sanitize($addr['phone']) ?></p>
                        <?php endif; ?>
                        <p class="text-xs text-gray-400 mt-1"><?= sanitize($addr['full_address']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Add New Address -->
            <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <?= renderIcon('plus', 'w-5 h-5 text-amber-400') ?>
                    Add New Address
                </h3>

                <form action="<?= BASE_URL ?>/profile/address/add" method="POST" id="add-address-form">
                    <?= csrfField() ?>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-2">Label</label>
                            <div class="flex flex-wrap gap-2" id="address-label-pills">
                                <button type="button" class="address-label-pill px-4 py-2 rounded-xl text-sm font-medium border transition-all duration-200 bg-amber-500 text-gray-900 border-amber-500" data-label="Home">Home</button>
                                <button type="button" class="address-label-pill px-4 py-2 rounded-xl text-sm font-medium border transition-all duration-200 bg-gray-900/50 text-gray-400 border-gray-700/50 hover:border-gray-600" data-label="Office">Office</button>
                                <button type="button" class="address-label-pill px-4 py-2 rounded-xl text-sm font-medium border transition-all duration-200 bg-gray-900/50 text-gray-400 border-gray-700/50 hover:border-gray-600" data-label="Other">Other</button>
                            </div>
                            <input type="hidden" id="address_label" name="address_label" value="Home">
                            <div id="custom-label-wrapper" class="mt-3 hidden">
                                <input type="text" id="custom_label" name="custom_label" maxlength="50"
                                       class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                       placeholder="Type custom label (e.g., Apartment, Gym)">
                            </div>
                        </div>

                        <div>
                            <label for="recipient_name" class="block text-sm font-semibold text-gray-300 mb-2">Recipient Name *</label>
                            <input type="text" id="recipient_name" name="recipient_name" required
                                   class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                   placeholder="Person receiving the delivery">
                        </div>

                        <div>
                            <label for="address_phone" class="block text-sm font-semibold text-gray-300 mb-2">Phone Number</label>
                            <input type="tel" id="address_phone" name="address_phone"
                                   class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                   placeholder="Contact number for this address">
                        </div>

                        <div>
                            <label for="full_address" class="block text-sm font-semibold text-gray-300 mb-2">Full Address *</label>
                            <textarea id="full_address" name="full_address" rows="2" required
                                      class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all resize-none"
                                      placeholder="Complete street address, building, floor, etc."></textarea>
                        </div>

                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="is_main" name="is_main" value="1"
                                   class="w-5 h-5 rounded border-gray-600 bg-gray-900 text-amber-500 focus:ring-amber-500/20">
                            <label for="is_main" class="text-sm font-semibold text-gray-300">Set as main address</label>
                        </div>
                    </div>

                    <button type="submit" class="mt-5 w-full py-3 bg-gray-700 hover:bg-gray-600 text-white font-bold rounded-xl transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2">
                        <?= renderIcon('plus', 'w-5 h-5') ?>
                        Add Address
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
if (isAdmin()) {
    require APP_ROOT . '/views/layouts/admin.php';
} else {
    require APP_ROOT . '/views/layouts/main.php';
}
?>
