<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PesanInAja - Order delicious food online with ease. Browse our menu, add to cart, and enjoy!">
    <title><?= sanitize($pageTitle ?? 'Home') ?> - <?= APP_NAME ?></title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                }
            }
        }
    </script>
</head>
<body class="bg-gray-950 text-gray-100 font-sans min-h-screen flex flex-col antialiased">

<?php
$activeOrderCount = 0;
if (isLoggedIn() && !isAdmin()) {
    $orderModelNav = new Order();
    $activeOrderCount = $orderModelNav->countActiveByUserId(getCurrentUserId());
}
?>

<!-- Navigation -->
<nav class="fixed top-0 left-0 right-0 z-40 bg-gray-950/80 backdrop-blur-xl border-b border-gray-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="<?= BASE_URL ?>/" class="flex items-center gap-2 group" id="nav-logo">
                <div class="w-9 h-9 bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/20 group-hover:shadow-amber-500/40 transition-shadow">
                    <?= renderIcon('fire', 'w-5 h-5 text-gray-900') ?>
                </div>
                <span class="text-xl font-extrabold bg-gradient-to-r from-amber-400 to-orange-400 bg-clip-text text-transparent">
                    <?= APP_NAME ?>
                </span>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center gap-1">
                <a href="<?= BASE_URL ?>/" id="nav-home" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50 transition-all duration-200">
                    <?= renderIcon('home', 'w-4 h-4 inline-block mr-1 -mt-0.5') ?> Home
                </a>
                <a href="<?= BASE_URL ?>/menu" id="nav-menu" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50 transition-all duration-200">
                    <?= renderIcon('menu-catalog', 'w-4 h-4 inline-block mr-1 -mt-0.5') ?> Menu
                </a>

                <?php if (isLoggedIn()): ?>
                    <?php if (!isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/cart" id="nav-cart" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50 transition-all duration-200 relative">
                        <?= renderIcon('cart', 'w-4 h-4 inline-block mr-1 -mt-0.5') ?> Cart
                        <?php if (isset($cartCount) && $cartCount > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-amber-500 text-gray-900 text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= BASE_URL ?>/orders" id="nav-orders" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50 transition-all duration-200 relative">
                        <?= renderIcon('clipboard', 'w-4 h-4 inline-block mr-1 -mt-0.5') ?> Orders
                        <?php if ($activeOrderCount > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center badge-pulse"><?= $activeOrderCount ?></span>
                        <?php endif; ?>
                    </a>
                    <?php endif; ?>

                    <?php if (isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/admin" id="nav-admin" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-amber-400 hover:text-amber-300 hover:bg-amber-500/10 transition-all duration-200">
                        <?= renderIcon('dashboard', 'w-4 h-4 inline-block mr-1 -mt-0.5') ?> Dashboard
                    </a>
                    <?php endif; ?>

                    <div class="w-px h-6 bg-gray-800 mx-2"></div>
                    <a href="<?= BASE_URL ?>/profile" id="nav-profile" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50 transition-all duration-200">
                        <?= renderIcon('user', 'w-4 h-4 inline-block mr-1 -mt-0.5') ?> <?= sanitize($_SESSION['full_name'] ?? '') ?>
                    </a>
                    <a href="<?= BASE_URL ?>/logout" id="nav-logout" class="px-4 py-2 rounded-lg text-sm font-medium text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-all duration-200">
                        <?= renderIcon('logout', 'w-4 h-4 inline-block mr-1 -mt-0.5') ?> Logout
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login" id="nav-login" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50 transition-all duration-200">
                        <?= renderIcon('login', 'w-4 h-4 inline-block mr-1 -mt-0.5') ?> Login
                    </a>
                    <a href="<?= BASE_URL ?>/register" id="nav-register" class="ml-1 px-5 py-2 rounded-xl text-sm font-bold bg-amber-500 hover:bg-amber-400 text-gray-900 transition-all duration-200 hover:scale-105 active:scale-95 shadow-lg shadow-amber-500/20">
                        Register
                    </a>
                <?php endif; ?>
            </div>

            <!-- Mobile menu button -->
            <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800/50 transition-all">
                <?= renderIcon('menu-catalog', 'w-6 h-6') ?>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div id="mobile-menu" class="md:hidden hidden border-t border-gray-800/50 bg-gray-950/95 backdrop-blur-xl">
        <div class="px-4 py-3 space-y-1">
            <a href="<?= BASE_URL ?>/" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50">Home</a>
            <a href="<?= BASE_URL ?>/menu" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50">Menu</a>
            <?php if (isLoggedIn()): ?>
                <?php if (!isAdmin()): ?>
                <a href="<?= BASE_URL ?>/cart" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50">Cart<?php if (isset($cartCount) && $cartCount > 0) echo ' (' . $cartCount . ')'; ?></a>
                <a href="<?= BASE_URL ?>/orders" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50">Orders<?php if ($activeOrderCount > 0) echo ' (' . $activeOrderCount . ')'; ?></a>
                <?php endif; ?>
                <?php if (isAdmin()): ?>
                <a href="<?= BASE_URL ?>/admin" class="block px-4 py-3 rounded-lg text-sm font-medium text-amber-400 hover:bg-amber-500/10">Dashboard</a>
                <?php endif; ?>
                <div class="border-t border-gray-800/50 my-2"></div>
                <a href="<?= BASE_URL ?>/profile" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50">My Profile</a>
                <a href="<?= BASE_URL ?>/logout" class="block px-4 py-3 rounded-lg text-sm font-medium text-red-400 hover:bg-red-500/10">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-800/50">Login</a>
                <a href="<?= BASE_URL ?>/register" class="block px-4 py-3 rounded-lg text-sm font-bold text-amber-400 hover:bg-amber-500/10">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="flex-1 pt-16">
    <?php require APP_ROOT . '/views/components/alert.php'; ?>
    <?= $content ?? '' ?>
</main>

<!-- Footer -->
<footer class="bg-gray-900/50 border-t border-gray-800/50 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center">
                    <?= renderIcon('fire', 'w-4 h-4 text-gray-900') ?>
                </div>
                <span class="font-bold text-gray-400"><?= APP_NAME ?></span>
            </div>
            <p class="text-sm text-gray-600">&copy; <?= date('Y') ?> <?= APP_NAME ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="<?= BASE_URL ?>/js/app.js"></script>
</body>
</html>
