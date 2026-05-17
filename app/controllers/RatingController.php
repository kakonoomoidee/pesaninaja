<?php

/**
 * Rating controller for food review submissions.
 *
 * Handles star rating and text review creation by customers
 * for menu items in their delivered orders.
 */
class RatingController
{
    /** @var Rating Rating model instance */
    private Rating $ratingModel;

    /** @var Order Order model instance */
    private Order $orderModel;

    /**
     * Initialize the controller with required models.
     */
    public function __construct()
    {
        $this->ratingModel = new Rating();
        $this->orderModel = new Order();
    }

    /**
     * Store a new rating for a menu item.
     *
     * @return void
     */
    public function store(): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/orders');
        }

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $menuId = (int) ($_POST['menu_id'] ?? 0);
        $rating = (int) ($_POST['rating'] ?? 0);
        $review = sanitize($_POST['review'] ?? '');

        $order = $this->orderModel->findById($orderId);

        if (!$order || $order['user_id'] !== getCurrentUserId()) {
            setFlash('error', 'Order not found.');
            redirect('/orders');
        }

        if ($order['status'] !== 'delivered') {
            setFlash('error', 'You can only rate delivered orders.');
            redirect('/orders/' . $orderId);
        }

        if ($rating < 1 || $rating > 5) {
            setFlash('error', 'Please select a rating between 1 and 5.');
            redirect('/orders/' . $orderId);
        }

        if ($this->ratingModel->hasUserRated($orderId, $menuId, getCurrentUserId())) {
            setFlash('error', 'You have already rated this item.');
            redirect('/orders/' . $orderId);
        }

        $this->ratingModel->create([
            'order_id' => $orderId,
            'menu_id'  => $menuId,
            'user_id'  => getCurrentUserId(),
            'rating'   => $rating,
            'review'   => $review,
        ]);

        setFlash('success', 'Thank you for your review!');
        redirect('/orders/' . $orderId);
    }
}
