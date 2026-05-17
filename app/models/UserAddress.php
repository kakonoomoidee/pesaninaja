<?php

/**
 * UserAddress model for managing saved delivery addresses.
 *
 * Handles CRUD operations for user-specific addresses including
 * main address designation and multi-address retrieval.
 */
class UserAddress
{
    /** @var PDO Database connection instance */
    private PDO $db;

    /**
     * Initialize the UserAddress model with a database connection.
     */
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Retrieve all saved addresses for a specific user.
     *
     * @param int $userId The user ID.
     * @return array List of address records ordered by main-first then newest.
     */
    public function getByUserId(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM user_addresses WHERE user_id = :user_id ORDER BY is_main DESC, created_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Find a single address by its ID.
     *
     * @param int $id The address ID.
     * @return array|false The address record or false if not found.
     */
    public function findById(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM user_addresses WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Retrieve the main (default) address for a user.
     *
     * @param int $userId The user ID.
     * @return array|false The main address record or false if none set.
     */
    public function getMain(int $userId)
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM user_addresses WHERE user_id = :user_id AND is_main = 1 LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch();
    }

    /**
     * Create a new saved address.
     *
     * @param array $data Associative array with user_id, label, recipient_name, phone, full_address, is_main.
     * @return int The ID of the newly created address.
     */
    public function create(array $data): int
    {
        if (!empty($data['is_main'])) {
            $this->clearMain($data['user_id']);
        }

        $stmt = $this->db->prepare(
            'INSERT INTO user_addresses (user_id, label, recipient_name, phone, full_address, is_main)
             VALUES (:user_id, :label, :recipient_name, :phone, :full_address, :is_main)'
        );

        $stmt->execute([
            'user_id'        => $data['user_id'],
            'label'          => $data['label'],
            'recipient_name' => $data['recipient_name'],
            'phone'          => $data['phone'] ?? null,
            'full_address'   => $data['full_address'],
            'is_main'        => $data['is_main'] ?? 0,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Update an existing saved address.
     *
     * @param int   $id   The address ID to update.
     * @param array $data Associative array of fields to update.
     * @return bool True on success.
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE user_addresses SET label = :label, recipient_name = :recipient_name,
             phone = :phone, full_address = :full_address WHERE id = :id'
        );

        return $stmt->execute([
            'id'             => $id,
            'label'          => $data['label'],
            'recipient_name' => $data['recipient_name'],
            'phone'          => $data['phone'] ?? null,
            'full_address'   => $data['full_address'],
        ]);
    }

    /**
     * Delete a saved address by its ID.
     *
     * @param int $id The address ID to delete.
     * @return bool True on success.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM user_addresses WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Set a specific address as the main address for a user.
     *
     * Clears the main flag from all other addresses belonging to the
     * same user before setting the designated address.
     *
     * @param int $userId    The user ID.
     * @param int $addressId The address ID to designate as main.
     * @return bool True on success.
     */
    public function setMain(int $userId, int $addressId): bool
    {
        $this->clearMain($userId);

        $stmt = $this->db->prepare(
            'UPDATE user_addresses SET is_main = 1 WHERE id = :id AND user_id = :user_id'
        );

        return $stmt->execute(['id' => $addressId, 'user_id' => $userId]);
    }

    /**
     * Remove the main flag from all addresses belonging to a user.
     *
     * @param int $userId The user ID.
     * @return void
     */
    private function clearMain(int $userId): void
    {
        $stmt = $this->db->prepare(
            'UPDATE user_addresses SET is_main = 0 WHERE user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);
    }
}
