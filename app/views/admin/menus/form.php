<?php
ob_start();
$isEdit = $menu !== null;
$formAction = $isEdit ? BASE_URL . '/admin/menus/update/' . $menu['id'] : BASE_URL . '/admin/menus/store';
$selectedCategoryId = $isEdit ? $menu['category_id'] : (int) old('category_id');
?>

<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="<?= BASE_URL ?>/admin/menus" class="text-gray-400 hover:text-white transition-colors" title="Back to Menu List">
                    <?= renderIcon('arrow-left', 'w-6 h-6') ?>
                </a>
                <h1 class="text-3xl font-black text-white"><?= $isEdit ? 'Edit Menu Item' : 'Add New Menu Item' ?></h1>
            </div>
            <p class="text-gray-400 ml-9">Fill out the details below to <?= $isEdit ? 'update the' : 'create a new' ?> item.</p>
        </div>
    </div>

    <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data" id="menu-form">
        <?= csrfField() ?>
        <input type="hidden" id="category_id" name="category_id" value="<?= $selectedCategoryId ?>">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Main Details -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-gray-800/40 backdrop-blur-md border border-gray-700/50 rounded-2xl p-6 shadow-2xl relative overflow-hidden">
                    <!-- Decorative background glow -->
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-gradient-to-br from-amber-500/5 to-orange-500/5 rounded-full blur-3xl pointer-events-none"></div>

                    <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
                        <?= renderIcon('file-text', 'w-5 h-5 text-amber-500') ?>
                        Basic Information
                    </h2>

                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-300 mb-2">Menu Name *</label>
                            <input type="text" id="name" name="name" required
                                   class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all"
                                   placeholder="e.g., Nasi Goreng Spesial"
                                   value="<?= sanitize($isEdit ? $menu['name'] : old('name')) ?>">
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-semibold text-gray-300 mb-2">Description</label>
                            <textarea id="description" name="description" rows="4"
                                      class="w-full px-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all resize-none"
                                      placeholder="Describe the ingredients, flavor, and style..."><?= sanitize($isEdit ? $menu['description'] : old('description')) ?></textarea>
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-semibold text-gray-300 mb-2">Price (Rp) *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-bold">Rp</span>
                                </div>
                                <input type="number" id="price" name="price" required min="0" step="1"
                                       class="w-full pl-12 pr-4 py-3 bg-gray-900/50 border border-gray-700/50 rounded-xl text-white placeholder-gray-600 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-all text-lg font-medium"
                                       placeholder="25000"
                                       value="<?= $isEdit ? (int) $menu['price'] : old('price') ?>">
                            </div>
                            <p id="price-warning" class="text-xs text-red-400 mt-2 hidden">Decimals are not allowed. Enter a whole number in Rupiah.</p>
                            <p id="price-hint" class="text-xs text-gray-600 mt-2">Enter price in Rupiah without dots or commas.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Meta & Actions -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Category & Visibility -->
                <div class="bg-gray-800/40 backdrop-blur-md border border-gray-700/50 rounded-2xl p-6 shadow-2xl">
                    <h2 class="text-lg font-bold text-white mb-5 flex items-center gap-2">
                        <?= renderIcon('tag', 'w-5 h-5 text-amber-500') ?>
                        Classification
                    </h2>
                    
                    <div class="mb-6">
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

                    <div class="pt-5 border-t border-gray-700/50">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input type="checkbox" id="is_available" name="is_available" value="1"
                                   class="w-5 h-5 rounded border-gray-600 bg-gray-900 text-amber-500 focus:ring-amber-500/20 transition-all cursor-pointer"
                                   <?= ($isEdit ? $menu['is_available'] : true) ? 'checked' : '' ?>>
                            <span class="text-sm font-semibold text-gray-300 group-hover:text-white transition-colors">Available for ordering</span>
                        </label>
                    </div>
                </div>

                <!-- Media -->
                <div class="bg-gray-800/40 backdrop-blur-md border border-gray-700/50 rounded-2xl p-6 shadow-2xl">
                    <h2 class="text-lg font-bold text-white mb-5 flex items-center gap-2">
                        <?= renderIcon('image', 'w-5 h-5 text-amber-500') ?>
                        Media
                    </h2>

                    <?php if ($isEdit && $menu['image']): ?>
                    <div class="mb-5 relative group rounded-xl overflow-hidden border border-gray-700/50">
                        <img src="<?= getMenuImageUrl($menu['image']) ?>" alt="Current image" class="w-full h-48 object-cover">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <span class="text-white text-sm font-bold tracking-wider uppercase">Current Image</span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div>
                        <label for="image" class="block text-sm font-semibold text-gray-300 mb-2"><?= $isEdit && $menu['image'] ? 'Upload New Image' : 'Upload Image' ?></label>
                        <input type="file" id="image" name="image" accept="image/*"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-amber-500/10 file:text-amber-400 hover:file:bg-amber-500/20 file:cursor-pointer file:transition-colors bg-gray-900/50 border border-gray-700/50 rounded-xl cursor-pointer">
                        <p class="text-xs text-gray-500 mt-3 flex items-center gap-1">
                            <?= renderIcon('info', 'w-4 h-4') ?>
                            JPG, PNG, or WebP. Max 5MB.
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-gray-900 font-black text-lg rounded-2xl transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-amber-500/20 active:scale-[0.98] flex items-center justify-center gap-2 mb-3">
                        <?= renderIcon($isEdit ? 'save' : 'plus', 'w-5 h-5') ?>
                        <?= $isEdit ? 'Save Changes' : 'Create Menu Item' ?>
                    </button>
                    <a href="<?= BASE_URL ?>/admin/menus" class="block w-full py-3.5 bg-gray-800 hover:bg-gray-700 text-white font-bold text-center rounded-2xl transition-colors border border-gray-700">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require APP_ROOT . '/views/layouts/admin.php';
?>
