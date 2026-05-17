<?php

/**
 * Order controller for customer order tracking.
 *
 * Displays order history and individual order details
 * with real-time status tracking for the customer.
 */
class OrderController
{
    /** @var Order Order model instance */
    private Order $orderModel;

    /** @var OrderItem OrderItem model instance */
    private OrderItem $orderItemModel;

    /** @var Rating Rating model instance */
    private Rating $ratingModel;

    /**
     * Initialize the controller with required models.
     */
    public function __construct()
    {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->ratingModel = new Rating();
    }

    /**
     * Display the customer's order history.
     *
     * @return void
     */
    public function index(): void
    {
        requireLogin();

        $pageTitle = 'My Orders';
        $orders = $this->orderModel->getByUserId(getCurrentUserId());
        $cartCount = (new Cart())->getItemCount(getCurrentUserId());

        renderView('orders/index', compact('pageTitle', 'orders', 'cartCount'));
    }

    /**
     * Display detailed information for a single order.
     *
     * @param int $id The order ID.
     * @return void
     */
    public function detail(int $id): void
    {
        requireLogin();

        $order = $this->orderModel->findById($id);

        if (!$order || $order['user_id'] !== getCurrentUserId()) {
            setFlash('error', 'Order not found.');
            redirect('/orders');
        }

        $pageTitle = 'Order #' . $order['order_number'];
        $orderItems = $this->orderItemModel->getByOrderId($id);
        $cartCount = (new Cart())->getItemCount(getCurrentUserId());

        $itemRatings = [];
        foreach ($orderItems as $item) {
            if ($item['menu_id']) {
                $itemRatings[$item['menu_id']] = $this->ratingModel->hasUserRated(
                    $id, $item['menu_id'], getCurrentUserId()
                );
            }
        }

        renderView('orders/detail', compact(
            'pageTitle', 'order', 'orderItems', 'cartCount', 'itemRatings'
        ));
    }
}
