<?php
ob_start();
$isEdit = $menu !== null;
$formAction = $isEdit ? BASE_URL . '/admin/menus/update/' . $menu['id'] : BASE_URL . '/admin/menus/store';
$selectedCategoryId = $isEdit ? $menu['category_id'] : (int) old('category_id');
?>

<div class="max-w-2xl">
    <a href="<?= BASE_URL ?>/admin/menus" class="inline-flex items-center gap-2 text-gray-400 hover:text-white text-sm font-medium mb-6 transition-colors">
        <?= renderIcon('arrow-left', 'w-4 h-4') ?> Back to Menu List
    </a>

    <div class="bg-gray-800/30 border border-gray-700/50 rounded-2xl p-6">
        <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data" id="menu-form">
            <?= csrfField() ?>
            <input type="hidden" id="category_id" name="category_id" value="<?= $selectedCategoryId ?>">

            <div class="space-y-5">
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-300 mb-2">Menu Name *</label>
                    <input type="text" id="name" name="name" required
                           class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                           value="<?= sanitize($isEdit ? $menu['name'] : old('name')) ?>">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-3">Category</label>
                    <div class="flex flex-wrap gap-2" id="category-pills">
                        <button type="button"
                                class="category-pill px-4 py-2 rounded-xl text-sm font-medium border transition-all duration-200 <?= $selectedCategoryId === 0 ? 'bg-amber-500 text-gray-900 border-amber-500 shadow-lg shadow-amber-500/20' : 'bg-gray-900/50 text-gray-400 border-gray-700/50 hover:border-gray-600' ?>"
                                data-category-id="0">
                            None
                        </button>
                        <?php foreach ($categories as $category): ?>
                        <button type="button"
                                class="category-pill px-4 py-2 rounded-xl text-sm font-medium border transition-all duration-200 <?= $selectedCategoryId === (int) $category['id'] ? 'bg-amber-500 text-gray-900 border-amber-500 shadow-lg shadow-amber-500/20' : 'bg-gray-900/50 text-gray-400 border-gray-700/50 hover:border-gray-600' ?>"
                                data-category-id="<?= $category['id'] ?>">
                            <?= sanitize($category['name']) ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-300 mb-2">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all resize-none"
                              placeholder="Describe this menu item..."><?= sanitize($isEdit ? $menu['description'] : old('description')) ?></textarea>
                </div>

                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-300 mb-2">Price (Rp) *</label>
                    <input type="number" id="price" name="price" required min="0" step="1"
                           class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                           placeholder="e.g., 25000"
                           value="<?= $isEdit ? (int) $menu['price'] : old('price') ?>">
                    <p id="price-warning" class="text-xs text-red-400 mt-1 hidden">Decimals are not allowed. Enter a whole number in Rupiah (e.g., 25000).</p>
                    <p id="price-hint" class="text-xs text-gray-600 mt-1">Enter price in Rupiah without dots or commas.</p>
                </div>

                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-300 mb-2">Image</label>
                    <?php if ($isEdit && $menu['image']): ?>
                    <div class="mb-3">
                        <img src="<?= getMenuImageUrl($menu['image']) ?>" alt="Current image" class="w-32 h-32 object-cover rounded-xl border border-gray-700/50">
                        <p class="text-xs text-gray-500 mt-1">Current image. Upload a new one to replace.</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-500/10 file:text-amber-400 hover:file:bg-amber-500/20 file:cursor-pointer">
                    <p class="text-xs text-gray-600 mt-1">JPG, PNG, or WebP. Max 5MB.</p>
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" id="is_available" name="is_available" value="1"
                           class="w-5 h-5 rounded border-gray-600 bg-gray-900 text-amber-500 focus:ring-amber-500/20"
                           <?= ($isEdit ? $menu['is_available'] : true) ? 'checked' : '' ?>>
                    <label for="is_available" class="text-sm font-semibold text-gray-300">Available for ordering</label>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-8">
                <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-gray-900 font-bold rounded-xl transition-all hover:scale-105 active:scale-95 shadow-lg shadow-amber-500/20 flex items-center gap-2">
                    <?= renderIcon($isEdit ? 'check' : 'plus', 'w-5 h-5') ?>
                    <?= $isEdit ? 'Update Menu' : 'Create Menu' ?>
                </button>
                <a href="<?= BASE_URL ?>/admin/menus" class="px-6 py-3 text-gray-400 hover:text-white font-medium transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/admin.php';
?>
