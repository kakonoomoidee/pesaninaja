<?php

/**
 * Menu controller for public catalog display and search.
 *
 * Handles the home page, menu listing with category filtering,
 * and keyword-based menu search functionality.
 */
class MenuController
{
    /** @var Menu Menu model instance */
    private Menu $menuModel;

    /** @var Cart Cart model instance */
    private Cart $cartModel;

    /**
     * Initialize the controller with required models.
     */
    public function __construct()
    {
        $this->menuModel = new Menu();
        $this->cartModel = new Cart();
    }

    /**
     * Display the home/landing page with featured menu items.
     *
     * @return void
     */
    public function home(): void
    {
        $pageTitle = 'Home';
        $menus = $this->menuModel->getAvailable();
        $categories = $this->menuModel->getCategories();
        $cartCount = isLoggedIn() ? $this->cartModel->getItemCount(getCurrentUserId()) : 0;

        renderView('home', compact('pageTitle', 'menus', 'categories', 'cartCount'));
    }

    /**
     * Display the full menu catalog with optional category filter.
     *
     * @return void
     */
    public function index(): void
    {
        $pageTitle = 'Menu';
        $categoryId = isset($_GET['category']) ? (int) $_GET['category'] : null;
        $menus = $this->menuModel->getAvailable($categoryId);
        $categories = $this->menuModel->getCategories();
        $cartCount = isLoggedIn() ? $this->cartModel->getItemCount(getCurrentUserId()) : 0;
        $selectedCategory = $categoryId;

        renderView('menu/index', compact('pageTitle', 'menus', 'categories', 'cartCount', 'selectedCategory'));
    }

    /**
     * Search menu items by keyword and display results.
     *
     * @return void
     */
    public function search(): void
    {
        $pageTitle = 'Search Results';
        $keyword = sanitize($_GET['q'] ?? '');
        $menus = !empty($keyword) ? $this->menuModel->search($keyword) : [];
        $categories = $this->menuModel->getCategories();
        $cartCount = isLoggedIn() ? $this->cartModel->getItemCount(getCurrentUserId()) : 0;

        renderView('menu/index', compact('pageTitle', 'menus', 'categories', 'cartCount', 'keyword'));
    }
}
