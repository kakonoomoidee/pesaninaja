<?php

/**
 * Admin controller for restaurant dashboard operations.
 *
 * Manages menu CRUD, order management, payment verification,
 * category management, and dashboard statistics display.
 */
class AdminController
{
    /** @var Menu Menu model instance */
    private Menu $menuModel;

    /** @var Order Order model instance */
    private Order $orderModel;

    /** @var OrderItem OrderItem model instance */
    private OrderItem $orderItemModel;

    /** @var User User model instance */
    private User $userModel;

    /**
     * Initialize the controller with required models.
     */
    public function __construct()
    {
        $this->menuModel = new Menu();
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->userModel = new User();
    }

    /**
     * Display the admin dashboard with overview statistics.
     *
     * @return void
     */
    public function dashboard(): void
    {
        requireAdmin();

        $pageTitle = 'Dashboard';
        $stats = $this->orderModel->getStats();
        $stats['total_menus'] = $this->menuModel->getCount();
        $stats['total_customers'] = $this->userModel->getCustomerCount();
        $recentOrders = $this->orderModel->getAll();
        $recentOrders = array_slice($recentOrders, 0, 5);

        renderView('admin/dashboard', compact('pageTitle', 'stats', 'recentOrders'));
    }

    /**
     * Display the menu management list for admin.
     *
     * @return void
     */
    public function menus(): void
    {
        requireAdmin();

        $pageTitle = 'Manage Menus';
        $menus = $this->menuModel->getAll();
        $categories = $this->menuModel->getCategories();

        renderView('admin/menus/index', compact('pageTitle', 'menus', 'categories'));
    }

    /**
     * Display the create menu form.
     *
     * @return void
     */
    public function createMenu(): void
    {
        requireAdmin();

        $pageTitle = 'Add New Menu';
        $categories = $this->menuModel->getCategories();
        $menu = null;

        renderView('admin/menus/form', compact('pageTitle', 'categories', 'menu'));
    }

    /**
     * Process the create menu form submission.
     *
     * @return void
     */
    public function storeMenu(): void
    {
        requireAdmin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/admin/menus');
        }

        $data = [
            'name'         => sanitize($_POST['name'] ?? ''),
            'description'  => sanitize($_POST['description'] ?? ''),
            'price'        => (float) ($_POST['price'] ?? 0),
            'category_id'  => (int) ($_POST['category_id'] ?? 0),
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
        ];

        if (empty($data['name']) || $data['price'] <= 0) {
            setFlash('error', 'Name and valid price are required.');
            setOldInput($data);
            redirect('/admin/menus/create');
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $filename = handleImageUpload($_FILES['image'], MENU_UPLOAD_DIR);
            if ($filename) {
                $data['image'] = $filename;
            } else {
                setFlash('error', 'Image upload failed. Use JPG, PNG, or WebP (max 5MB).');
                setOldInput($data);
                redirect('/admin/menus/create');
            }
        }

        $this->menuModel->create($data);
        clearOldInput();
        setFlash('success', 'Menu item created successfully.');
        redirect('/admin/menus');
    }

    /**
     * Display the edit menu form for a specific item.
     *
     * @param int $id The menu item ID to edit.
     * @return void
     */
    public function editMenu(int $id): void
    {
        requireAdmin();

        $menu = $this->menuModel->findById($id);
        if (!$menu) {
            setFlash('error', 'Menu item not found.');
            redirect('/admin/menus');
        }

        $pageTitle = 'Edit Menu';
        $categories = $this->menuModel->getCategories();

        renderView('admin/menus/form', compact('pageTitle', 'categories', 'menu'));
    }

    /**
     * Process the update menu form submission.
     *
     * @param int $id The menu item ID to update.
     * @return void
     */
    public function updateMenu(int $id): void
    {
        requireAdmin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/admin/menus');
        }

        $data = [
            'name'         => sanitize($_POST['name'] ?? ''),
            'description'  => sanitize($_POST['description'] ?? ''),
            'price'        => (float) ($_POST['price'] ?? 0),
            'category_id'  => (int) ($_POST['category_id'] ?? 0),
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
        ];

        if (empty($data['name']) || $data['price'] <= 0) {
            setFlash('error', 'Name and valid price are required.');
            redirect('/admin/menus/edit/' . $id);
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $filename = handleImageUpload($_FILES['image'], MENU_UPLOAD_DIR);
            if ($filename) {
                $data['image'] = $filename;
            }
        }

        $this->menuModel->update($id, $data);
        setFlash('success', 'Menu item updated successfully.');
        redirect('/admin/menus');
    }

    /**
     * Delete a menu item.
     *
     * @param int $id The menu item ID to delete.
     * @return void
     */
    public function deleteMenu(int $id): void
    {
        requireAdmin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/admin/menus');
        }

        $this->menuModel->delete($id);
        setFlash('success', 'Menu item deleted.');
        redirect('/admin/menus');
    }

    /**
     * Display all orders for admin management.
     *
     * @return void
     */
    public function orders(): void
    {
        requireAdmin();

        $pageTitle = 'Manage Orders';
        $statusFilter = $_GET['status'] ?? null;
        $orders = $this->orderModel->getAll($statusFilter);

        renderView('admin/orders/index', compact('pageTitle', 'orders', 'statusFilter'));
    }

    /**
     * Display detailed order information for admin review.
     *
     * @param int $id The order ID.
     * @return void
     */
    public function orderDetail(int $id): void
    {
        requireAdmin();

        $order = $this->orderModel->findById($id);
        if (!$order) {
            setFlash('error', 'Order not found.');
            redirect('/admin/orders');
        }

        $pageTitle = 'Order #' . $order['order_number'];
        $orderItems = $this->orderItemModel->getByOrderId($id);

        renderView('admin/orders/detail', compact('pageTitle', 'order', 'orderItems'));
    }

    /**
     * Update the fulfillment status of an order.
     *
     * @param int $id The order ID.
     * @return void
     */
    public function updateOrderStatus(int $id): void
    {
        requireAdmin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/admin/orders/' . $id);
        }

        $status = sanitize($_POST['status'] ?? '');
        $validStatuses = ['pending', 'confirmed', 'cooking', 'ready', 'delivered', 'cancelled'];

        if (!in_array($status, $validStatuses, true)) {
            setFlash('error', 'Invalid status.');
            redirect('/admin/orders/' . $id);
        }

        $this->orderModel->updateStatus($id, $status);

        $order = $this->orderModel->findById($id);
        if ($order) {
            $this->storeCustomerNotification(
                $order['user_id'],
                'Your order #' . $order['order_number'] . ' status has been updated to: ' . ucfirst($status)
            );
        }

        setFlash('success', 'Order status updated to: ' . ucfirst($status));
        redirect('/admin/orders/' . $id);
    }

    /**
     * Verify/approve payment proof for an order.
     *
     * @param int $id The order ID.
     * @return void
     */
    public function verifyPayment(int $id): void
    {
        requireAdmin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/admin/orders/' . $id);
        }

        $this->orderModel->updatePaymentStatus($id, 'verified');
        $this->orderModel->updateStatus($id, 'confirmed');

        $order = $this->orderModel->findById($id);
        if ($order) {
            $this->storeCustomerNotification(
                $order['user_id'],
                'Payment for order #' . $order['order_number'] . ' has been verified and confirmed.'
            );
        }

        setFlash('success', 'Payment verified and order confirmed.');
        redirect('/admin/orders/' . $id);
    }

    /**
     * Reject payment proof for an order.
     *
     * @param int $id The order ID.
     * @return void
     */
    public function rejectPayment(int $id): void
    {
        requireAdmin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/admin/orders/' . $id);
        }

        $this->orderModel->updatePaymentStatus($id, 'rejected');

        $order = $this->orderModel->findById($id);
        if ($order) {
            $this->storeCustomerNotification(
                $order['user_id'],
                'Payment for order #' . $order['order_number'] . ' was rejected. Please re-upload a valid proof.'
            );
        }

        setFlash('success', 'Payment rejected. Customer will be notified.');
        redirect('/admin/orders/' . $id);
    }

    /**
     * Display category management page.
     *
     * @return void
     */
    public function categories(): void
    {
        requireAdmin();

        $pageTitle = 'Manage Categories';
        $categories = $this->menuModel->getCategories();

        renderView('admin/categories/index', compact('pageTitle', 'categories'));
    }

    /**
     * Create a new category.
     *
     * @return void
     */
    public function storeCategory(): void
    {
        requireAdmin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/admin/categories');
        }

        $name = sanitize($_POST['name'] ?? '');
        $slug = strtolower(str_replace(' ', '-', $name));

        if (empty($name)) {
            setFlash('error', 'Category name is required.');
            redirect('/admin/categories');
        }

        $this->menuModel->createCategory($name, $slug);
        setFlash('success', 'Category created successfully.');
        redirect('/admin/categories');
    }

    /**
     * Delete a category.
     *
     * @param int $id The category ID.
     * @return void
     */
    public function deleteCategory(int $id): void
    {
        requireAdmin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/admin/categories');
        }

        $this->menuModel->deleteCategory($id);
        setFlash('success', 'Category deleted.');
        redirect('/admin/categories');
    }

    /**
     * Store a notification message for a specific customer user.
     *
     * Uses a simple file-based queue stored in the uploads directory.
     * The customer's next page load will read and clear these notifications.
     *
     * @param int    $userId  The target customer's user ID.
     * @param string $message The notification message content.
     * @return void
     */
    private function storeCustomerNotification(int $userId, string $message): void
    {
        $notifDir = PUBLIC_ROOT . '/uploads/.notifications/';
        if (!is_dir($notifDir)) {
            mkdir($notifDir, 0755, true);
        }

        $file = $notifDir . $userId . '.json';
        $notifications = [];

        if (file_exists($file)) {
            $existing = json_decode(file_get_contents($file), true);
            if (is_array($existing)) {
                $notifications = $existing;
            }
        }

        $notifications[] = [
            'message'    => $message,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        file_put_contents($file, json_encode($notifications));
    }
}
