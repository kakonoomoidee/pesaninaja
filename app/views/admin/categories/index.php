<?php ob_start(); ?>

<div class="max-w-2xl">
    <!-- Add Category Form -->
    <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6 mb-6">
        <h2 class="text-lg font-bold text-white mb-4">Add New Category</h2>
        <form action="<?= BASE_URL ?>/admin/categories/store" method="POST" class="flex items-end gap-3" id="add-category-form">
            <?= csrfField() ?>
            <div class="flex-1">
                <label for="category_name" class="block text-sm font-semibold text-gray-300 mb-2">Category Name</label>
                <input type="text" id="category_name" name="name" required
                       class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                       placeholder="e.g., Seafood">
            </div>
            <button type="submit" class="px-5 py-3 bg-amber-500 hover:bg-amber-400 text-gray-900 font-bold rounded-xl transition-all hover:scale-105 active:scale-95 flex items-center gap-2 flex-shrink-0">
                <?= renderIcon('plus', 'w-5 h-5') ?>
                Add
            </button>
        </form>
    </div>

    <!-- Categories List -->
    <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-700/50 bg-gray-800/30">
            <h2 class="text-lg font-bold text-white">All Categories</h2>
        </div>

        <?php if (!empty($categories)): ?>
        <div class="divide-y divide-gray-700/30">
            <?php foreach ($categories as $category): ?>
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-800/30 transition-colors">
                <div>
                    <p class="text-white font-medium"><?= sanitize($category['name']) ?></p>
                    <p class="text-xs text-gray-500"><?= sanitize($category['slug']) ?></p>
                </div>
                <form action="<?= BASE_URL ?>/admin/categories/delete/<?= $category['id'] ?>" method="POST" class="inline" onsubmit="return confirm('Delete this category? Menu items using it will become uncategorized.')">
                    <?= csrfField() ?>
                    <button type="submit" class="p-2 rounded-lg text-gray-500 hover:text-red-400 hover:bg-red-500/10 transition-all" title="Delete">
                        <?= renderIcon('trash', 'w-5 h-5') ?>
                    </button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-12">
            <p class="text-gray-500">No categories yet.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/admin.php';
?>
