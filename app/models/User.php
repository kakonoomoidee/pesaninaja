<?php

/**
 * User model for authentication and user management.
 *
 * Handles user creation, retrieval, and authentication operations
 * using PDO prepared statements for secure database interaction.
 */
class User
{
    /** @var PDO Database connection instance */
    private PDO $db;

    /**
     * Initialize the User model with a database connection.
     */
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a user by their unique ID.
     *
     * @param int $id The user ID to search for.
     * @return array|false The user record or false if not found.
     */
    public function findById(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Find a user by their username.
     *
     * @param string $username The username to search for.
     * @return array|false The user record or false if not found.
     */
    public function findByUsername(string $username)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    /**
     * Find a user by their email address.
     *
     * @param string $email The email to search for.
     * @return array|false The user record or false if not found.
     */
    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Create a new user account with hashed password.
     *
     * @param array $data Associative array with keys: username, email, password, full_name, phone, address.
     * @return bool True on successful creation.
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password, full_name, phone, address, role)
             VALUES (:username, :email, :password, :full_name, :phone, :address, :role)'
        );

        return $stmt->execute([
            'username'  => $data['username'],
            'email'     => $data['email'],
            'password'  => password_hash($data['password'], PASSWORD_DEFAULT),
            'full_name' => $data['full_name'],
            'phone'     => $data['phone'] ?? null,
            'address'   => $data['address'] ?? null,
            'role'      => $data['role'] ?? 'customer',
        ]);
    }

    /**
     * Authenticate a user by verifying username and password.
     *
     * @param string $username The submitted username.
     * @param string $password The submitted plaintext password.
     * @return array|false The user record on success, or false on failure.
     */
    public function authenticate(string $username, string $password)
    {
        $user = $this->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    /**
     * Update a user's profile information.
     *
     * @param int   $id   The user ID to update.
     * @param array $data Associative array of fields to update.
     * @return bool True on successful update.
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET full_name = :full_name, phone = :phone, address = :address WHERE id = :id'
        );

        return $stmt->execute([
            'id'        => $id,
            'full_name' => $data['full_name'],
            'phone'     => $data['phone'] ?? null,
            'address'   => $data['address'] ?? null,
        ]);
    }

    /**
     * Get the total count of registered customers.
     *
     * @return int The number of customer accounts.
     */
    public function getCustomerCount(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'");
        return (int) $stmt->fetchColumn();
    }
}
