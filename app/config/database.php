<?php

/**
 * Database configuration and PDO connection provider.
 *
 * Reads credentials from environment variables loaded by the .env
 * file. Establishes a singleton PDO connection to the MySQL database
 * with proper error handling and UTF-8 charset support.
 */
class Database
{
    /** @var PDO|null Singleton PDO instance */
    private static ?PDO $instance = null;

    /**
     * Retrieve the singleton PDO database connection.
     *
     * @return PDO The active database connection instance.
     * @throws PDOException If the connection cannot be established.
     */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $host   = env('DB_HOST', 'localhost');
            $dbName = env('DB_NAME', 'pesaninaja_db');
            $user   = env('DB_USER', 'root');
            $pass   = env('DB_PASS', '');

            $dsn = 'mysql:host=' . $host . ';dbname=' . $dbName . ';charset=utf8mb4';
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            self::$instance = new PDO($dsn, $user, $pass, $options);
        }

        return self::$instance;
    }
}
