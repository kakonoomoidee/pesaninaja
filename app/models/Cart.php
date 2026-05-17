<?php

/**
 * Cart model for managing the shopping cart.
 *
 * Handles database-backed cart operations for logged-in users,
 * including adding items, updating quantities, and calculating totals.
 */
class Cart
{
    /** @var PDO Database connection instance */
    private PDO $db;

    /**
     * Initialize the Cart model with a database connection.
     */
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Retrieve all cart items for a specific user with menu details.
     *
     * @param int $userId The user ID to retrieve cart items for.
     * @return array List of cart items with associated menu information.
     */
    public function getByUserId(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT ci.*, m.name, m.price, m.image, m.is_available,
                    (ci.quantity * m.price) AS subtotal
             FROM cart_items ci
             JOIN menus m ON ci.menu_id = m.id
             WHERE ci.user_id = :user_id
             ORDER BY ci.created_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Add an item to the cart or increment its quantity if it already exists.
     *
     * @param int $userId The user ID.
     * @param int $menuId The menu item ID to add.
     * @param int $quantity The quantity to add.
     * @return bool True on success.
     */
    public function addItem(int $userId, int $menuId, int $quantity = 1): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO cart_items (user_id, menu_id, quantity)
             VALUES (:user_id, :menu_id, :quantity)
             ON DUPLICATE KEY UPDATE quantity = quantity + :add_qty'
        );

        return $stmt->execute([
            'user_id'  => $userId,
            'menu_id'  => $menuId,
            'quantity' => $quantity,
            'add_qty'  => $quantity,
        ]);
    }

    /**
     * Update the quantity of a specific cart item.
     *
     * @param int $id       The cart item ID.
     * @param int $userId   The user ID for ownership validation.
     * @param int $quantity The new quantity value.
     * @return bool True on success.
     */
    public function updateQuantity(int $id, int $userId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $this->removeItem($id, $userId);
        }

        $stmt = $this->db->prepare(
            'UPDATE cart_items SET quantity = :quantity WHERE id = :id AND user_id = :user_id'
        );

        return $stmt->execute([
            'id'       => $id,
            'user_id'  => $userId,
            'quantity' => $quantity,
        ]);
    }

    /**
     * Remove a specific item from the cart.
     *
     * @param int $id     The cart item ID to remove.
     * @param int $userId The user ID for ownership validation.
     * @return bool True on success.
     */
    public function removeItem(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM cart_items WHERE id = :id AND user_id = :user_id'
        );

        return $stmt->execute([
            'id'      => $id,
            'user_id' => $userId,
        ]);
    }

    /**
     * Clear all cart items for a specific user.
     *
     * @param int $userId The user ID whose cart should be cleared.
     * @return bool True on success.
     */
    public function clearCart(int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM cart_items WHERE user_id = :user_id');
        return $stmt->execute(['user_id' => $userId]);
    }

    /**
     * Calculate the total price of all items in a user's cart.
     *
     * @param int $userId The user ID.
     * @return float The total cart amount.
     */
    public function getCartTotal(int $userId): float
    {
        $stmt = $this->db->prepare(
            'SELECT SUM(ci.quantity * m.price)
             FROM cart_items ci
             JOIN menus m ON ci.menu_id = m.id
             WHERE ci.user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);
        return (float) ($stmt->fetchColumn() ?: 0);
    }

    /**
     * Get the total number of items in a user's cart.
     *
     * @param int $userId The user ID.
     * @return int The total item count.
     */
    public function getItemCount(int $userId): int
    {
        $stmt = $this->db->prepare(
            'SELECT SUM(quantity) FROM cart_items WHERE user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);
        return (int) ($stmt->fetchColumn() ?: 0);
    }
}
