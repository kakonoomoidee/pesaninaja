<?php

/**
 * Order model for managing customer orders.
 *
 * Handles order creation, status updates, payment verification,
 * and order retrieval with associated items and user information.
 */
class Order
{
    /** @var PDO Database connection instance */
    private PDO $db;

    /**
     * Initialize the Order model with a database connection.
     */
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Create a new order record.
     *
     * @param array $data Associative array containing order details.
     * @return int The ID of the newly created order.
     */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO orders (user_id, order_number, total_amount, tax_amount, grand_total,
                                 notes, customer_name, customer_phone, customer_address)
             VALUES (:user_id, :order_number, :total_amount, :tax_amount, :grand_total,
                     :notes, :customer_name, :customer_phone, :customer_address)'
        );

        $stmt->execute([
            'user_id'          => $data['user_id'],
            'order_number'     => $data['order_number'],
            'total_amount'     => $data['total_amount'],
            'tax_amount'       => $data['tax_amount'],
            'grand_total'      => $data['grand_total'],
            'notes'            => $data['notes'] ?? null,
            'customer_name'    => $data['customer_name'],
            'customer_phone'   => $data['customer_phone'] ?? null,
            'customer_address' => $data['customer_address'] ?? null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Find an order by its ID with user information.
     *
     * @param int $id The order ID.
     * @return array|false The order record or false if not found.
     */
    public function findById(int $id)
    {
        $stmt = $this->db->prepare(
            'SELECT o.*, u.username, u.full_name AS user_full_name, u.email AS user_email
             FROM orders o
             JOIN users u ON o.user_id = u.id
             WHERE o.id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Retrieve all orders for a specific customer, newest first.
     *
     * @param int $userId The customer user ID.
     * @return array List of the customer's orders.
     */
    public function getByUserId(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Retrieve all orders with optional status filter for the admin dashboard.
     *
     * @param string|null $status Filter by order status, or null for all.
     * @return array List of orders with user information.
     */
    public function getAll(?string $status = null): array
    {
        $sql = 'SELECT o.*, u.username, u.full_name AS user_full_name
                FROM orders o
                JOIN users u ON o.user_id = u.id';
        $params = [];

        if ($status !== null) {
            $sql .= ' WHERE o.status = :status';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY o.created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Update the fulfillment status of an order.
     *
     * @param int    $id     The order ID.
     * @param string $status The new status value.
     * @return bool True on success.
     */
    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE orders SET status = :status WHERE id = :id');
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    /**
     * Update the payment status of an order.
     *
     * @param int    $id     The order ID.
     * @param string $status The new payment status value.
     * @return bool True on success.
     */
    public function updatePaymentStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE orders SET payment_status = :status WHERE id = :id');
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    /**
     * Store the payment proof filename for an order.
     *
     * @param int    $id       The order ID.
     * @param string $filename The uploaded payment proof filename.
     * @return bool True on success.
     */
    public function uploadPaymentProof(int $id, string $filename): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE orders SET payment_proof = :filename, payment_status = 'uploaded' WHERE id = :id"
        );
        return $stmt->execute(['id' => $id, 'filename' => $filename]);
    }

    /**
     * Get aggregate order statistics for the admin dashboard.
     *
     * @return array Associative array with total_orders, total_revenue, pending_orders, and today_orders.
     */
    public function getStats(): array
    {
        $stats = [];

        $stmt = $this->db->query('SELECT COUNT(*) FROM orders');
        $stats['total_orders'] = (int) $stmt->fetchColumn();

        $stmt = $this->db->query("SELECT COALESCE(SUM(grand_total), 0) FROM orders WHERE payment_status = 'verified'");
        $stats['total_revenue'] = (float) $stmt->fetchColumn();

        $stmt = $this->db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
        $stats['pending_orders'] = (int) $stmt->fetchColumn();

        $stmt = $this->db->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()");
        $stats['today_orders'] = (int) $stmt->fetchColumn();

        return $stats;
    }

    /**
     * Count active (in-progress) orders for a specific customer.
     *
     * @param int $userId The customer user ID.
     * @return int The number of orders not yet delivered or cancelled.
     */
    public function countActiveByUserId(int $userId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM orders WHERE user_id = :user_id AND status NOT IN ('delivered', 'cancelled')"
        );
        $stmt->execute(['user_id' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Count all active orders system-wide awaiting processing or delivery.
     *
     * @return int The total number of non-terminal orders.
     */
    public function countAllActive(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM orders WHERE status NOT IN ('delivered', 'cancelled')"
        );
        return (int) $stmt->fetchColumn();
    }

    /**
     * Count orders requiring immediate admin action.
     *
     * @return int Orders with pending status or uploaded payment awaiting verification.
     */
    public function countPendingActions(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM orders WHERE status = 'pending' OR payment_status = 'uploaded'"
        );
        return (int) $stmt->fetchColumn();
    }

    /**
     * Retrieve recent pending orders for admin notification banner.
     *
     * @param int $limit Maximum number of orders to return.
     * @return array List of recent pending orders with customer names.
     */
    public function getRecentPending(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT o.id, o.order_number, o.grand_total, o.created_at, u.full_name AS user_full_name
             FROM orders o
             JOIN users u ON o.user_id = u.id
             WHERE o.status = 'pending'
             ORDER BY o.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
