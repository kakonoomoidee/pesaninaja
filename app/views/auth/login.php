<?php ob_start(); ?>

<div class="min-h-[85vh] flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-2xl shadow-amber-500/20">
                <?= renderIcon('fire', 'w-8 h-8 text-gray-900') ?>
            </div>
            <h1 class="text-3xl font-black text-white mb-2">Welcome Back</h1>
            <p class="text-gray-400">Sign in to your <?= APP_NAME ?> account</p>
        </div>

        <div class="bg-gray-800/30 backdrop-blur-sm border border-gray-700/50 rounded-2xl p-8">
            <form action="<?= BASE_URL ?>/login" method="POST" id="login-form">
                <?= csrfField() ?>

                <div class="mb-5">
                    <label for="username" class="block text-sm font-semibold text-gray-300 mb-2">Username</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                            <?= renderIcon('user', 'w-5 h-5') ?>
                        </span>
                        <input type="text" id="username" name="username" required
                               class="w-full pl-12 pr-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                               placeholder="Enter your username" value="<?= old('username') ?>">
                    </div>
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                            <?= renderIcon('login', 'w-5 h-5') ?>
                        </span>
                        <input type="password" id="password" name="password" required
                               class="w-full pl-12 pr-12 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                               placeholder="Enter your password">
                        <button type="button" class="password-toggle absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300 transition-colors" data-target="password">
                            <span class="icon-eye"><?= renderIcon('eye', 'w-5 h-5') ?></span>
                            <span class="icon-eye-off hidden"><?= renderIcon('eye-off', 'w-5 h-5') ?></span>
                        </button>
                    </div>
                </div>

                <button type="submit" id="login-submit" class="w-full py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-gray-900 font-bold rounded-xl shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2">
                    <?= renderIcon('login', 'w-5 h-5') ?>
                    Sign In
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-500 text-sm">
                    Don't have an account?
                    <a href="<?= BASE_URL ?>/register" class="text-amber-400 hover:text-amber-300 font-semibold transition-colors">Register here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/main.php';
?>
