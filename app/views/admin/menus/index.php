<?php ob_start(); ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-gray-400">Manage your restaurant menu items</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/menus/create" id="add-menu-btn" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-gray-900 font-bold rounded-xl flex items-center gap-2 transition-all hover:scale-105 active:scale-95 shadow-lg shadow-amber-500/20">
        <?= renderIcon('plus', 'w-5 h-5') ?>
        Add Menu Item
    </a>
</div>

<div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl overflow-hidden">
    <?php if (!empty($menus)): ?>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-500 border-b border-gray-700/50 bg-gray-800/30">
                    <th class="px-6 py-4 font-semibold">Item</th>
                    <th class="px-6 py-4 font-semibold">Category</th>
                    <th class="px-6 py-4 font-semibold">Price</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700/30">
                <?php foreach ($menus as $menu): ?>
                <tr class="hover:bg-gray-800/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl overflow-hidden flex-shrink-0 bg-gray-800">
                                <img src="<?= getMenuImageUrl($menu['image'] ?? null) ?>" alt="" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <p class="font-semibold text-white"><?= sanitize($menu['name']) ?></p>
                                <p class="text-xs text-gray-500 truncate max-w-[200px]"><?= sanitize(truncateText($menu['description'] ?? '', 50)) ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-400"><?= sanitize($menu['category_name'] ?? 'Uncategorized') ?></td>
                    <td class="px-6 py-4 text-amber-400 font-semibold"><?= formatCurrency($menu['price']) ?></td>
                    <td class="px-6 py-4">
                        <?php if ($menu['is_available']): ?>
                        <span class="bg-emerald-500/10 text-emerald-400 text-xs font-bold px-2.5 py-1 rounded-full">Available</span>
                        <?php else: ?>
                        <span class="bg-red-500/10 text-red-400 text-xs font-bold px-2.5 py-1 rounded-full">Unavailable</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="<?= BASE_URL ?>/admin/menus/edit/<?= $menu['id'] ?>" class="p-2 rounded-lg text-gray-500 hover:text-amber-400 hover:bg-amber-500/10 transition-all" title="Edit">
                                <?= renderIcon('edit', 'w-5 h-5') ?>
                            </a>
                            <form action="<?= BASE_URL ?>/admin/menus/delete/<?= $menu['id'] ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this item?')">
                                <?= csrfField() ?>
                                <button type="submit" class="p-2 rounded-lg text-gray-500 hover:text-red-400 hover:bg-red-500/10 transition-all" title="Delete">
                                    <?= renderIcon('trash', 'w-5 h-5') ?>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-16">
        <div class="w-16 h-16 bg-gray-800/50 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <?= renderIcon('tag', 'w-8 h-8 text-gray-600') ?>
        </div>
        <p class="text-gray-400 font-medium">No menu items yet.</p>
        <p class="text-gray-600 text-sm mt-1">Click "Add Menu Item" to get started.</p>
    </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/admin.php';
?>
