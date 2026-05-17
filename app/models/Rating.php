<?php

/**
 * Rating model for customer food reviews.
 *
 * Manages star ratings and text reviews submitted by customers
 * for delivered order items, with duplicate prevention.
 */
class Rating
{
    /** @var PDO Database connection instance */
    private PDO $db;

    /**
     * Initialize the Rating model with a database connection.
     */
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Create a new rating for a menu item within an order.
     *
     * @param array $data Associative array with keys: order_id, menu_id, user_id, rating, review.
     * @return bool True on successful creation.
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO ratings (order_id, menu_id, user_id, rating, review)
             VALUES (:order_id, :menu_id, :user_id, :rating, :review)'
        );

        return $stmt->execute([
            'order_id' => $data['order_id'],
            'menu_id'  => $data['menu_id'],
            'user_id'  => $data['user_id'],
            'rating'   => $data['rating'],
            'review'   => $data['review'] ?? null,
        ]);
    }

    /**
     * Get all ratings for a specific menu item with user information.
     *
     * @param int $menuId The menu item ID.
     * @return array List of ratings with username.
     */
    public function getByMenuId(int $menuId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, u.username, u.full_name
             FROM ratings r
             JOIN users u ON r.user_id = u.id
             WHERE r.menu_id = :menu_id
             ORDER BY r.created_at DESC'
        );
        $stmt->execute(['menu_id' => $menuId]);
        return $stmt->fetchAll();
    }

    /**
     * Calculate the average rating for a menu item.
     *
     * @param int $menuId The menu item ID.
     * @return float The average rating (0.0 if no ratings).
     */
    public function getAverageByMenuId(int $menuId): float
    {
        $stmt = $this->db->prepare('SELECT AVG(rating) FROM ratings WHERE menu_id = :menu_id');
        $stmt->execute(['menu_id' => $menuId]);
        return round((float) $stmt->fetchColumn(), 1);
    }

    /**
     * Check if a user has already rated a specific item in an order.
     *
     * @param int $orderId The order ID.
     * @param int $menuId  The menu item ID.
     * @param int $userId  The user ID.
     * @return bool True if a rating already exists.
     */
    public function hasUserRated(int $orderId, int $menuId, int $userId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM ratings
             WHERE order_id = :order_id AND menu_id = :menu_id AND user_id = :user_id'
        );
        $stmt->execute([
            'order_id' => $orderId,
            'menu_id'  => $menuId,
            'user_id'  => $userId,
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Get the total count of ratings in the system.
     *
     * @return int The total number of ratings.
     */
    public function getCount(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM ratings');
        return (int) $stmt->fetchColumn();
    }
}
