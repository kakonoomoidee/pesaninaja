<?php

/**
 * Checkout controller for order placement and payment.
 *
 * Manages the checkout flow including order review, order creation
 * with tax calculation, and payment proof upload handling.
 */
class CheckoutController
{
    /** @var Cart Cart model instance */
    private Cart $cartModel;

    /** @var Order Order model instance */
    private Order $orderModel;

    /** @var OrderItem OrderItem model instance */
    private OrderItem $orderItemModel;

    /**
     * Initialize the controller with required models.
     */
    public function __construct()
    {
        $this->cartModel = new Cart();
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
    }

    /**
     * Display the checkout review page with cart summary and delivery form.
     *
     * @return void
     */
    public function index(): void
    {
        requireLogin();

        $userId = getCurrentUserId();
        $cartItems = $this->cartModel->getByUserId($userId);

        if (empty($cartItems)) {
            setFlash('error', 'Your cart is empty.');
            redirect('/menu');
        }

        $pageTitle = 'Checkout';
        $cartTotal = $this->cartModel->getCartTotal($userId);
        $taxAmount = $cartTotal * TAX_RATE;
        $grandTotal = $cartTotal + $taxAmount;
        $cartCount = $this->cartModel->getItemCount($userId);

        $userModel = new User();
        $user = $userModel->findById($userId);

        renderView('checkout/index', compact(
            'pageTitle', 'cartItems', 'cartTotal', 'taxAmount', 'grandTotal', 'cartCount', 'user'
        ));
    }

    /**
     * Process the checkout and create a new order.
     *
     * @return void
     */
    public function process(): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request. Please try again.');
            redirect('/checkout');
        }

        $userId = getCurrentUserId();
        $cartItems = $this->cartModel->getByUserId($userId);

        if (empty($cartItems)) {
            setFlash('error', 'Your cart is empty.');
            redirect('/menu');
        }

        $cartTotal = $this->cartModel->getCartTotal($userId);
        $taxAmount = $cartTotal * TAX_RATE;
        $grandTotal = $cartTotal + $taxAmount;

        $orderData = [
            'user_id'          => $userId,
            'order_number'     => generateOrderNumber(),
            'total_amount'     => $cartTotal,
            'tax_amount'       => $taxAmount,
            'grand_total'      => $grandTotal,
            'notes'            => sanitize($_POST['notes'] ?? ''),
            'customer_name'    => sanitize($_POST['customer_name'] ?? ''),
            'customer_phone'   => sanitize($_POST['customer_phone'] ?? ''),
            'customer_address' => sanitize($_POST['customer_address'] ?? ''),
        ];

        if (empty($orderData['customer_name'])) {
            setFlash('error', 'Please enter your name.');
            redirect('/checkout');
        }

        $orderId = $this->orderModel->create($orderData);
        $this->orderItemModel->createFromCart($orderId, $cartItems);
        $this->cartModel->clearCart($userId);

        setFlash('success', 'Order placed successfully! Please upload payment proof.');
        redirect('/orders/' . $orderId);
    }

    /**
     * Handle payment proof image upload for an order.
     *
     * @param int $orderId The order ID to attach the payment proof to.
     * @return void
     */
    public function uploadPayment(int $orderId): void
    {
        requireLogin();

        if (!validateCsrf()) {
            setFlash('error', 'Invalid request.');
            redirect('/orders/' . $orderId);
        }

        $order = $this->orderModel->findById($orderId);

        if (!$order || $order['user_id'] !== getCurrentUserId()) {
            setFlash('error', 'Order not found.');
            redirect('/orders');
        }

        if (!isset($_FILES['payment_proof']) || $_FILES['payment_proof']['error'] === UPLOAD_ERR_NO_FILE) {
            setFlash('error', 'Please select a payment proof image.');
            redirect('/orders/' . $orderId);
        }

        $filename = handleImageUpload($_FILES['payment_proof'], PAYMENT_UPLOAD_DIR);

        if ($filename) {
            $this->orderModel->uploadPaymentProof($orderId, $filename);
            setFlash('success', 'Payment proof uploaded successfully. Waiting for verification.');
        } else {
            setFlash('error', 'Failed to upload image. Please use JPG, PNG, or WebP format (max 5MB).');
        }

        redirect('/orders/' . $orderId);
    }
}
