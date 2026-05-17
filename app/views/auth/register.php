<?php ob_start(); ?>

<div class="min-h-[85vh] flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-lg">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-2xl shadow-amber-500/20">
                <?= renderIcon('user', 'w-8 h-8 text-gray-900') ?>
            </div>
            <h1 class="text-3xl font-black text-white mb-2">Create Account</h1>
            <p class="text-gray-400">Join <?= APP_NAME ?> and start ordering</p>
        </div>

        <div class="bg-gray-800/30 backdrop-blur-sm border border-gray-700/50 rounded-2xl p-8">
            <form action="<?= BASE_URL ?>/register" method="POST" id="register-form">
                <?= csrfField() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label for="full_name" class="block text-sm font-semibold text-gray-300 mb-2">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required
                               class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                               placeholder="Your full name" value="<?= old('full_name') ?>">
                    </div>
                    <div>
                        <label for="username" class="block text-sm font-semibold text-gray-300 mb-2">Username *</label>
                        <input type="text" id="username" name="username" required
                               class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                               placeholder="Choose a username" value="<?= old('username') ?>">
                    </div>
                </div>

                <div class="mb-5">
                    <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">Email Address *</label>
                    <input type="email" id="email" name="email" required
                           class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                           placeholder="you@example.com" value="<?= old('email') ?>">
                </div>

                <div class="mb-5">
                    <label for="phone" class="block text-sm font-semibold text-gray-300 mb-2">Phone Number</label>
                    <input type="tel" id="phone" name="phone"
                           class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                           placeholder="081234567890" value="<?= old('phone') ?>">
                </div>

                <div class="mb-5">
                    <label for="address" class="block text-sm font-semibold text-gray-300 mb-2">Delivery Address</label>
                    <textarea id="address" name="address" rows="2"
                              class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all resize-none"
                              placeholder="Your delivery address"><?= old('address') ?></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">Password *</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                   class="w-full px-4 pr-12 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                   placeholder="Min. 6 characters">
                            <button type="button" class="password-toggle absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300 transition-colors" data-target="password">
                                <span class="icon-eye"><?= renderIcon('eye', 'w-5 h-5') ?></span>
                                <span class="icon-eye-off hidden"><?= renderIcon('eye-off', 'w-5 h-5') ?></span>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="confirm_password" class="block text-sm font-semibold text-gray-300 mb-2">Confirm Password *</label>
                        <div class="relative">
                            <input type="password" id="confirm_password" name="confirm_password" required
                                   class="w-full px-4 pr-12 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                   placeholder="Repeat password">
                            <button type="button" class="password-toggle absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300 transition-colors" data-target="confirm_password">
                                <span class="icon-eye"><?= renderIcon('eye', 'w-5 h-5') ?></span>
                                <span class="icon-eye-off hidden"><?= renderIcon('eye-off', 'w-5 h-5') ?></span>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" id="register-submit" class="w-full py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-gray-900 font-bold rounded-xl shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2">
                    <?= renderIcon('user', 'w-5 h-5') ?>
                    Create Account
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-500 text-sm">
                    Already have an account?
                    <a href="<?= BASE_URL ?>/login" class="text-amber-400 hover:text-amber-300 font-semibold transition-colors">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/main.php';
?>
