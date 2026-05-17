<?php ob_start(); ?>

<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-white">Manage Categories</h1>
        <p class="text-gray-400 mt-2">Organize your menu items into logical groups for easier browsing.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Add Category Form -->
        <div class="lg:col-span-1">
            <div class="bg-gray-800/40 backdrop-blur-md border border-gray-700/50 rounded-2xl p-6 sticky top-6 shadow-2xl">
                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center mb-5 shadow-lg shadow-amber-500/20">
                    <?= renderIcon('plus', 'w-6 h-6 text-gray-900') ?>
                </div>
                
                <h2 class="text-xl font-bold text-white mb-2">New Category</h2>
                <p class="text-sm text-gray-400 mb-6">Create a new category to group related menu items.</p>
                
                <form action="<?= BASE_URL ?>/admin/categories/store" method="POST" id="add-category-form">
                    <?= csrfField() ?>
                    <div class="space-y-5">
                        <div>
                            <label for="category_name" class="block text-sm font-semibold text-gray-300 mb-2">Category Name</label>
                            <input type="text" id="category_name" name="name" required
                                   class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                   placeholder="e.g., Seafood, Beverages">
                        </div>
                        <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-gray-900 font-bold rounded-xl transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2">
                            <?= renderIcon('check', 'w-5 h-5') ?>
                            Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Categories Grid -->
        <div class="lg:col-span-2">
            <?php if (!empty($categories)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php foreach ($categories as $category): ?>
                <div class="group relative bg-gray-800/30 border border-gray-700/50 hover:border-amber-500/30 rounded-2xl p-5 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-amber-500/10 overflow-hidden">
                    <!-- Decorative background glow -->
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-gradient-to-br from-amber-500/10 to-orange-500/10 rounded-full blur-2xl group-hover:from-amber-500/20 group-hover:to-orange-500/20 transition-all duration-500"></div>
                    
                    <div class="relative z-10 flex items-start justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-gray-900/50 border border-gray-700/50 flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform duration-300">
                                <?= renderIcon('folder', 'w-5 h-5') ?>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white group-hover:text-amber-400 transition-colors"><?= sanitize($category['name']) ?></h3>
                                <p class="text-xs text-gray-500 font-mono mt-0.5">/<?= sanitize($category['slug']) ?></p>
                            </div>
                        </div>
                        
                        <form action="<?= BASE_URL ?>/admin/categories/delete/<?= $category['id'] ?>" method="POST" class="inline" data-confirm="Are you sure? Menu items in this category will become uncategorized.">
                            <?= csrfField() ?>
                            <button type="submit" class="p-2 rounded-lg text-gray-500 hover:text-red-400 hover:bg-red-500/10 opacity-0 group-hover:opacity-100 transition-all duration-200" title="Delete Category">
                                <?= renderIcon('trash', 'w-5 h-5') ?>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl flex flex-col items-center justify-center py-20 px-4 text-center">
                <div class="w-16 h-16 bg-gray-900/50 rounded-full flex items-center justify-center text-gray-600 mb-4">
                    <?= renderIcon('folder', 'w-8 h-8') ?>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">No Categories Found</h3>
                <p class="text-gray-500 text-sm max-w-sm">You haven't created any menu categories yet. Use the form to create your first one.</p>
            </div>
            <?php endif; ?>
        </div>
        
    </div>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/admin.php';
?>
