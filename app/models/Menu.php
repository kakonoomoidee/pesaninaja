<?php

/**
 * Menu model for food and beverage item management.
 *
 * Provides CRUD operations, search functionality, category filtering,
 * and availability management for menu items.
 */
class Menu
{
    /** @var PDO Database connection instance */
    private PDO $db;

    /**
     * Initialize the Menu model with a database connection.
     */
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Retrieve all menu items with their category names.
     *
     * @return array List of all menu items.
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT m.*, c.name AS category_name
             FROM menus m
             LEFT JOIN categories c ON m.category_id = c.id
             ORDER BY m.created_at DESC'
        );
        return $stmt->fetchAll();
    }

    /**
     * Retrieve only available menu items, optionally filtered by category.
     *
     * @param int|null $categoryId The category ID to filter by, or null for all.
     * @return array List of available menu items.
     */
    public function getAvailable(?int $categoryId = null): array
    {
        $sql = 'SELECT m.*, c.name AS category_name
                FROM menus m
                LEFT JOIN categories c ON m.category_id = c.id
                WHERE m.is_available = 1';
        $params = [];

        if ($categoryId !== null) {
            $sql .= ' AND m.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $sql .= ' ORDER BY m.name ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Find a single menu item by its ID.
     *
     * @param int $id The menu item ID.
     * @return array|false The menu record or false if not found.
     */
    public function findById(int $id)
    {
        $stmt = $this->db->prepare(
            'SELECT m.*, c.name AS category_name
             FROM menus m
             LEFT JOIN categories c ON m.category_id = c.id
             WHERE m.id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Create a new menu item.
     *
     * @param array $data Associative array with keys: name, description, price, category_id, image, is_available.
     * @return bool True on successful creation.
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO menus (category_id, name, description, price, image, is_available)
             VALUES (:category_id, :name, :description, :price, :image, :is_available)'
        );

        return $stmt->execute([
            'category_id'  => $data['category_id'] ?: null,
            'name'         => $data['name'],
            'description'  => $data['description'] ?? '',
            'price'        => $data['price'],
            'image'        => $data['image'] ?? null,
            'is_available' => $data['is_available'] ?? 1,
        ]);
    }

    /**
     * Update an existing menu item.
     *
     * @param int   $id   The menu item ID to update.
     * @param array $data Associative array of fields to update.
     * @return bool True on successful update.
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE menus SET category_id = :category_id, name = :name, description = :description,
                price = :price, is_available = :is_available';
        $params = [
            'id'           => $id,
            'category_id'  => $data['category_id'] ?: null,
            'name'         => $data['name'],
            'description'  => $data['description'] ?? '',
            'price'        => $data['price'],
            'is_available' => $data['is_available'] ?? 1,
        ];

        if (isset($data['image'])) {
            $sql .= ', image = :image';
            $params['image'] = $data['image'];
        }

        $sql .= ' WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete a menu item by its ID.
     *
     * @param int $id The menu item ID to delete.
     * @return bool True on successful deletion.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM menus WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Search menu items by name keyword.
     *
     * @param string $keyword The search keyword.
     * @return array List of matching available menu items.
     */
    public function search(string $keyword): array
    {
        $stmt = $this->db->prepare(
            'SELECT m.*, c.name AS category_name
             FROM menus m
             LEFT JOIN categories c ON m.category_id = c.id
             WHERE m.is_available = 1 AND m.name LIKE :keyword
             ORDER BY m.name ASC'
        );
        $stmt->execute(['keyword' => '%' . $keyword . '%']);
        return $stmt->fetchAll();
    }

    /**
     * Get all menu categories.
     *
     * @return array List of categories.
     */
    public function getCategories(): array
    {
        $stmt = $this->db->query('SELECT * FROM categories ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    /**
     * Create a new category.
     *
     * @param string $name The category name.
     * @param string $slug The URL-safe slug.
     * @return bool True on successful creation.
     */
    public function createCategory(string $name, string $slug): bool
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name, slug) VALUES (:name, :slug)');
        return $stmt->execute(['name' => $name, 'slug' => $slug]);
    }

    /**
     * Delete a category by its ID.
     *
     * @param int $id The category ID.
     * @return bool True on successful deletion.
     */
    public function deleteCategory(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Get the average star rating for a menu item.
     *
     * @param int $id The menu item ID.
     * @return float The average rating, or 0 if no ratings exist.
     */
    public function getAverageRating(int $id): float
    {
        $stmt = $this->db->prepare('SELECT AVG(rating) FROM ratings WHERE menu_id = :id');
        $stmt->execute(['id' => $id]);
        return round((float) $stmt->fetchColumn(), 1);
    }

    /**
     * Get the total count of menu items.
     *
     * @return int The total number of menu items.
     */
    public function getCount(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM menus');
        return (int) $stmt->fetchColumn();
    }
}
