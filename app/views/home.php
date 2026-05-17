<?php ob_start(); ?>

<!-- Hero Section -->
<section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-amber-500/5 via-transparent to-orange-500/5"></div>
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-amber-500/5 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
        <div class="text-center max-w-3xl mx-auto">
            <div class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/20 text-amber-400 text-sm font-semibold px-4 py-2 rounded-full mb-6">
                <?= renderIcon('fire', 'w-4 h-4') ?>
                <span>Fresh & Delicious Food Delivered</span>
            </div>

            <h1 class="text-4xl md:text-6xl lg:text-7xl font-black text-white leading-tight mb-6">
                Order Food
                <span class="bg-gradient-to-r from-amber-400 via-orange-400 to-red-400 bg-clip-text text-transparent">Online</span>
                With Ease
            </h1>

            <p class="text-lg md:text-xl text-gray-400 mb-10 max-w-2xl mx-auto leading-relaxed">
                Browse our curated menu, add your favorites to cart, and enjoy hassle-free ordering. Freshly prepared meals delivered to your doorstep.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="<?= BASE_URL ?>/menu" id="hero-browse-menu" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-gray-900 font-bold text-lg rounded-2xl shadow-2xl shadow-amber-500/20 hover:shadow-amber-500/40 transition-all duration-300 hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                    <?= renderIcon('menu-catalog', 'w-5 h-5') ?>
                    Browse Menu
                </a>
                <?php if (!isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>/register" id="hero-register" class="w-full sm:w-auto px-8 py-4 bg-gray-800/50 hover:bg-gray-800 text-white font-bold text-lg rounded-2xl border border-gray-700/50 hover:border-gray-600 transition-all duration-300 flex items-center justify-center gap-2">
                    <?= renderIcon('user', 'w-5 h-5') ?>
                    Create Account
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-4">How It Works</h2>
            <p class="text-gray-400 max-w-xl mx-auto">Simple steps to get your favorite food delivered</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-8 bg-gray-800/30 border border-gray-700/30 rounded-2xl hover:border-amber-500/20 transition-colors group">
                <div class="w-16 h-16 bg-amber-500/10 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform">
                    <?= renderIcon('search', 'w-8 h-8 text-amber-400') ?>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Browse & Choose</h3>
                <p class="text-gray-400">Explore our diverse menu with various categories of delicious food and drinks.</p>
            </div>

            <div class="text-center p-8 bg-gray-800/30 border border-gray-700/30 rounded-2xl hover:border-amber-500/20 transition-colors group">
                <div class="w-16 h-16 bg-orange-500/10 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform">
                    <?= renderIcon('cart', 'w-8 h-8 text-orange-400') ?>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Add to Cart</h3>
                <p class="text-gray-400">Select your favorite items and adjust quantities in your shopping cart.</p>
            </div>

            <div class="text-center p-8 bg-gray-800/30 border border-gray-700/30 rounded-2xl hover:border-amber-500/20 transition-colors group">
                <div class="w-16 h-16 bg-red-500/10 rounded-2xl flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform">
                    <?= renderIcon('check-circle', 'w-8 h-8 text-red-400') ?>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Checkout & Enjoy</h3>
                <p class="text-gray-400">Place your order, upload payment proof, and track your order status live.</p>
            </div>
        </div>
    </div>
</section>

<!-- Popular Menu Section -->
<?php if (!empty($menus)): ?>
<section class="py-16 md:py-24 bg-gray-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-white mb-2">Popular Menu</h2>
                <p class="text-gray-400">Our most loved dishes</p>
            </div>
            <a href="<?= BASE_URL ?>/menu" class="hidden sm:flex items-center gap-2 text-amber-400 hover:text-amber-300 font-semibold transition-colors">
                View All
                <?= renderIcon('chevron-right', 'w-4 h-4') ?>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach (array_slice($menus, 0, 8) as $menu): ?>
                <?php require APP_ROOT . '/views/components/menu-card.php'; ?>
            <?php endforeach; ?>
        </div>

        <div class="mt-10 text-center sm:hidden">
            <a href="<?= BASE_URL ?>/menu" class="inline-flex items-center gap-2 text-amber-400 hover:text-amber-300 font-semibold transition-colors">
                View All Menu
                <?= renderIcon('chevron-right', 'w-4 h-4') ?>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/main.php';
?>
