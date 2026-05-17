<?php

/**
 * Checkout controller for order placement and payment.
 *
 * Manages the checkout flow including multi-address delivery selection,
 * order creation with tax calculation, and payment proof upload handling.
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
     * Display the checkout review page with cart summary and delivery options.
     *
     * Loads saved addresses and user profile data for the 3-tab delivery
     * selection interface (main address, saved address, manual input).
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

        $addressModel = new UserAddress();
        $savedAddresses = $addressModel->getByUserId($userId);
        $mainAddress = $addressModel->getMain($userId);

        renderView('checkout/index', compact(
            'pageTitle', 'cartItems', 'cartTotal', 'taxAmount', 'grandTotal',
            'cartCount', 'user', 'savedAddresses', 'mainAddress'
        ));
    }

    /**
     * Process the checkout and create a new order.
     *
     * Resolves delivery information from one of three modes:
     * - main: uses the user's profile main address
     * - saved: uses a selected saved address by ID
     * - manual: uses the manually entered form fields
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

        $deliveryMode = sanitize($_POST['delivery_mode'] ?? 'manual');
        $customerName = '';
        $customerPhone = '';
        $customerAddress = '';

        switch ($deliveryMode) {
            case 'main':
                $userModel = new User();
                $user = $userModel->findById($userId);
                $addressModel = new UserAddress();
                $mainAddr = $addressModel->getMain($userId);

                if ($mainAddr) {
                    $customerName = $mainAddr['recipient_name'];
                    $customerPhone = $mainAddr['phone'] ?? '';
                    $customerAddress = $mainAddr['full_address'];
                } else {
                    $customerName = $user['full_name'] ?? '';
                    $customerPhone = $user['phone'] ?? '';
                    $customerAddress = $user['address'] ?? '';
                }
                break;

            case 'saved':
                $addressId = (int) ($_POST['address_id'] ?? 0);
                if ($addressId > 0) {
                    $addressModel = new UserAddress();
                    $addr = $addressModel->findById($addressId);
                    if ($addr && $addr['user_id'] === $userId) {
                        $customerName = $addr['recipient_name'];
                        $customerPhone = $addr['phone'] ?? '';
                        $customerAddress = $addr['full_address'];
                    }
                }
                break;

            case 'manual':
            default:
                $customerName = sanitize($_POST['customer_name'] ?? '');
                $customerPhone = sanitize($_POST['customer_phone'] ?? '');
                $customerAddress = sanitize($_POST['customer_address'] ?? '');
                break;
        }

        if (empty($customerName)) {
            setFlash('error', 'Please provide delivery recipient information.');
            redirect('/checkout');
        }

        $orderData = [
            'user_id'          => $userId,
            'order_number'     => generateOrderNumber(),
            'total_amount'     => $cartTotal,
            'tax_amount'       => $taxAmount,
            'grand_total'      => $grandTotal,
            'notes'            => sanitize($_POST['notes'] ?? ''),
            'customer_name'    => $customerName,
            'customer_phone'   => $customerPhone,
            'customer_address' => $customerAddress,
        ];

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
