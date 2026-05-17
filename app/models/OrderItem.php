<?php

/**
 * OrderItem model for managing individual items within an order.
 *
 * Snapshots menu details at the time of order placement to preserve
 * pricing integrity even if the menu is subsequently modified.
 */
class OrderItem
{
    /** @var PDO Database connection instance */
    private PDO $db;

    /**
     * Initialize the OrderItem model with a database connection.
     */
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Create order items from the user's current cart contents.
     *
     * @param int   $orderId  The parent order ID.
     * @param array $cartItems Array of cart items with menu details.
     * @return bool True if all items were inserted successfully.
     */
    public function createFromCart(int $orderId, array $cartItems): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO order_items (order_id, menu_id, menu_name, menu_price, quantity, subtotal)
             VALUES (:order_id, :menu_id, :menu_name, :menu_price, :quantity, :subtotal)'
        );

        foreach ($cartItems as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $stmt->execute([
                'order_id'   => $orderId,
                'menu_id'    => $item['menu_id'],
                'menu_name'  => $item['name'],
                'menu_price' => $item['price'],
                'quantity'   => $item['quantity'],
                'subtotal'   => $subtotal,
            ]);
        }

        return true;
    }

    /**
     * Retrieve all items belonging to a specific order.
     *
     * @param int $orderId The order ID.
     * @return array List of order items.
     */
    public function getByOrderId(int $orderId): array
    {
        $stmt = $this->db->prepare(
            'SELECT oi.*, m.image
             FROM order_items oi
             LEFT JOIN menus m ON oi.menu_id = m.id
             WHERE oi.order_id = :order_id'
        );
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll();
    }
}
