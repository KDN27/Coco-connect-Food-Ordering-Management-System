<?php

declare(strict_types=1);

namespace CocoConnect\Core;

use PDO;
use RuntimeException;

/**
 * Encapsulates PDO creation and manages a single shared database connection.
 *
 * OOP Pillars:
 * - Encapsulation: connection credentials, configuration, and singleton state
 *   are private and cannot be mutated directly from outside.
 */
final class DatabaseConnection
{
    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    private function __clone()
    {
    }

    public function __wakeup(): void
    {
        throw new RuntimeException('Cannot unserialize DatabaseConnection singleton.');
    }

    public static function getInstance(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $productionConfig = dirname(__DIR__, 2) . '/config/production.php';

        if (is_file($productionConfig)) {
            $pdo = require $productionConfig;
            if (!$pdo instanceof PDO) {
                throw new RuntimeException('Production database config must return a PDO instance.');
            }
            self::$instance = $pdo;
            return self::$instance;
        }

        $host = getenv('COCOCONNECT_DB_HOST');
        $port = getenv('COCOCONNECT_DB_PORT');
        $database = getenv('COCOCONNECT_DB_NAME');
        $username = getenv('COCOCONNECT_DB_USER');
        $password = getenv('COCOCONNECT_DB_PASSWORD');

        $requiredConfig = [
            'COCOCONNECT_DB_HOST' => $host,
            'COCOCONNECT_DB_PORT' => $port,
            'COCOCONNECT_DB_NAME' => $database,
            'COCOCONNECT_DB_USER' => $username,
            'COCOCONNECT_DB_PASSWORD' => $password,
        ];

        foreach ($requiredConfig as $name => $value) {
            if ($value === false || $value === '') {
                throw new RuntimeException("Missing required database environment variable: {$name}");
            }
        }

        if (strtolower((string) $username) === 'root') {
            throw new RuntimeException('The database account must not use the root user.');
        }

        self::$instance = new PDO(
            "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        return self::$instance;
    }
}
