<?php

/**
 * Cart controller for shopping cart management.
 *
 * Handles adding items to cart, updating quantities,
 * removing items, and displaying the cart summary.
 */
class CartController
{
    /** @var Cart Cart model instance */
    private Cart $cartModel;

    /**
     * Initialize the controller with required models.
     */
    public function __construct()
    {
        $this->cartModel = new Cart();
    }

    /**
     * Display the cart page with all items and totals.
     *
     * @return void
     */
    public function index(): void
    {
        requireLogin();

        $pageTitle = 'Shopping Cart';
        $userId = getCurrentUserId();
        $cartItems = $this->cartModel->getByUserId($userId);
        $cartTotal = $this->cartModel->getCartTotal($userId);
        $taxAmount = $cartTotal * TAX_RATE;
        $grandTotal = $cartTotal + $taxAmount;
        $cartCount = $this->cartModel->getItemCount($userId);

        renderView('cart/index', compact(
            'pageTitle', 'cartItems', 'cartTotal', 'taxAmount', 'grandTotal', 'cartCount'
        ));
    }

    /**
     * Add a menu item to the cart.
     *
     * @return void
     */
    public function add(): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request. Please try again.');
            redirect('/menu');
        }

        $menuId = (int) ($_POST['menu_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);

        if ($menuId <= 0 || $quantity <= 0) {
            setFlash('error', 'Invalid item or quantity.');
            redirect('/menu');
        }

        $menuModel = new Menu();
        $menu = $menuModel->findById($menuId);

        if (!$menu || !$menu['is_available']) {
            setFlash('error', 'This menu item is not available.');
            redirect('/menu');
        }

        $this->cartModel->addItem(getCurrentUserId(), $menuId, $quantity);
        setFlash('success', sanitize($menu['name']) . ' added to cart.');
        redirect('/menu');
    }

    /**
     * Update the quantity of a cart item.
     *
     * @return void
     */
    public function update(): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/cart');
        }

        $cartItemId = (int) ($_POST['cart_item_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);

        $this->cartModel->updateQuantity($cartItemId, getCurrentUserId(), $quantity);
        setFlash('success', 'Cart updated.');
        redirect('/cart');
    }

    /**
     * Remove an item from the cart.
     *
     * @return void
     */
    public function remove(): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/cart');
        }

        $cartItemId = (int) ($_POST['cart_item_id'] ?? 0);
        $this->cartModel->removeItem($cartItemId, getCurrentUserId());
        setFlash('success', 'Item removed from cart.');
        redirect('/cart');
    }
}
