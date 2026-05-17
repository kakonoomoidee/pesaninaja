<?php

/**
 * Route dispatcher for PesanInAja.
 *
 * Maps incoming URL patterns and HTTP methods to their corresponding
 * controller actions. Supports both exact string matches and regex
 * patterns for dynamic segments (e.g., resource IDs). This file is
 * included by the front controller after all bootstrapping is complete.
 */

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$method = $_SERVER['REQUEST_METHOD'];

switch (true) {

    // --------------------------------------------------------
    // Home
    // --------------------------------------------------------
    case $url === '':
        $controller = new MenuController();
        $controller->home();
        break;

    // --------------------------------------------------------
    // Authentication Routes
    // --------------------------------------------------------
    case $url === 'login' && $method === 'GET':
        $controller = new AuthController();
        $controller->loginForm();
        break;

    case $url === 'login' && $method === 'POST':
        $controller = new AuthController();
        $controller->login();
        break;

    case $url === 'register' && $method === 'GET':
        $controller = new AuthController();
        $controller->registerForm();
        break;

    case $url === 'register' && $method === 'POST':
        $controller = new AuthController();
        $controller->register();
        break;

    case $url === 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    // --------------------------------------------------------
    // Profile Routes (Authenticated)
    // --------------------------------------------------------
    case $url === 'profile' && $method === 'GET':
        $controller = new ProfileController();
        $controller->edit();
        break;

    case $url === 'profile/update' && $method === 'POST':
        $controller = new ProfileController();
        $controller->update();
        break;

    case $url === 'profile/address/add' && $method === 'POST':
        $controller = new ProfileController();
        $controller->addAddress();
        break;

    case preg_match('/^profile\/address\/update\/(\d+)$/', $url, $matches) && $method === 'POST':
        $controller = new ProfileController();
        $controller->updateAddress($matches[1]);
        break;

    case preg_match('/^profile\/address\/delete\/(\d+)$/', $url, $matches) && $method === 'POST':
        $controller = new ProfileController();
        $controller->deleteAddress($matches[1]);
        break;

    case preg_match('/^profile\/address\/main\/(\d+)$/', $url, $matches) && $method === 'POST':
        $controller = new ProfileController();
        $controller->setMainAddress($matches[1]);
        break;

    // --------------------------------------------------------
    // Menu Routes (Public)
    // --------------------------------------------------------
    case $url === 'menu':
        $controller = new MenuController();
        $controller->index();
        break;

    case $url === 'menu/search':
        $controller = new MenuController();
        $controller->search();
        break;

    // --------------------------------------------------------
    // Cart Routes (Authenticated)
    // --------------------------------------------------------
    case $url === 'cart' && $method === 'GET':
        $controller = new CartController();
        $controller->index();
        break;

    case $url === 'cart/add' && $method === 'POST':
        $controller = new CartController();
        $controller->add();
        break;

    case $url === 'cart/update' && $method === 'POST':
        $controller = new CartController();
        $controller->update();
        break;

    case $url === 'cart/remove' && $method === 'POST':
        $controller = new CartController();
        $controller->remove();
        break;

    // --------------------------------------------------------
    // Checkout Routes (Authenticated)
    // --------------------------------------------------------
    case $url === 'checkout' && $method === 'GET':
        $controller = new CheckoutController();
        $controller->index();
        break;

    case $url === 'checkout' && $method === 'POST':
        $controller = new CheckoutController();
        $controller->process();
        break;

    case preg_match('/^checkout\/payment\/(\d+)$/', $url, $matches) && $method === 'POST':
        $controller = new CheckoutController();
        $controller->uploadPayment($matches[1]);
        break;

    // --------------------------------------------------------
    // Order Routes (Authenticated)
    // --------------------------------------------------------
    case $url === 'orders':
        $controller = new OrderController();
        $controller->index();
        break;

    case preg_match('/^orders\/(\d+)$/', $url, $matches):
        $controller = new OrderController();
        $controller->detail($matches[1]);
        break;

    // --------------------------------------------------------
    // Rating Routes (Authenticated)
    // --------------------------------------------------------
    case $url === 'rating' && $method === 'POST':
        $controller = new RatingController();
        $controller->store();
        break;

    // --------------------------------------------------------
    // Admin Routes
    // --------------------------------------------------------
    case $url === 'admin':
        $controller = new AdminController();
        $controller->dashboard();
        break;

    case $url === 'admin/menus' && $method === 'GET':
        $controller = new AdminController();
        $controller->menus();
        break;

    case $url === 'admin/menus/create' && $method === 'GET':
        $controller = new AdminController();
        $controller->createMenu();
        break;

    case $url === 'admin/menus/store' && $method === 'POST':
        $controller = new AdminController();
        $controller->storeMenu();
        break;

    case preg_match('/^admin\/menus\/edit\/(\d+)$/', $url, $matches) && $method === 'GET':
        $controller = new AdminController();
        $controller->editMenu($matches[1]);
        break;

    case preg_match('/^admin\/menus\/update\/(\d+)$/', $url, $matches) && $method === 'POST':
        $controller = new AdminController();
        $controller->updateMenu($matches[1]);
        break;

    case preg_match('/^admin\/menus\/delete\/(\d+)$/', $url, $matches) && $method === 'POST':
        $controller = new AdminController();
        $controller->deleteMenu($matches[1]);
        break;

    case $url === 'admin/orders' && $method === 'GET':
        $controller = new AdminController();
        $controller->orders();
        break;

    case preg_match('/^admin\/orders\/(\d+)$/', $url, $matches) && $method === 'GET':
        $controller = new AdminController();
        $controller->orderDetail($matches[1]);
        break;

    case preg_match('/^admin\/orders\/status\/(\d+)$/', $url, $matches) && $method === 'POST':
        $controller = new AdminController();
        $controller->updateOrderStatus($matches[1]);
        break;

    case preg_match('/^admin\/orders\/verify\/(\d+)$/', $url, $matches) && $method === 'POST':
        $controller = new AdminController();
        $controller->verifyPayment($matches[1]);
        break;

    case preg_match('/^admin\/orders\/reject\/(\d+)$/', $url, $matches) && $method === 'POST':
        $controller = new AdminController();
        $controller->rejectPayment($matches[1]);
        break;

    case $url === 'admin/categories' && $method === 'GET':
        $controller = new AdminController();
        $controller->categories();
        break;

    case $url === 'admin/categories/store' && $method === 'POST':
        $controller = new AdminController();
        $controller->storeCategory();
        break;

    case preg_match('/^admin\/categories\/delete\/(\d+)$/', $url, $matches) && $method === 'POST':
        $controller = new AdminController();
        $controller->deleteCategory($matches[1]);
        break;

    // --------------------------------------------------------
    // 404 Not Found
    // --------------------------------------------------------
    default:
        http_response_code(404);
        renderView('404');
        break;
}
