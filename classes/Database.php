<?php
/**
 * classes/Database.php
 * PDO singleton helper — ensures one connection per request lifecycle.
 *
 * Usage:
 *   $pdo = Database::getInstance();
 *   $stmt = $pdo->prepare('SELECT * FROM tabs WHERE id = ?');
 *   $stmt->execute([$id]);
 *   $row = $stmt->fetch();
 */

class Database
{
    private static ?PDO $instance = null;

    /** Prevent direct instantiation */
    private function __construct() {}
    private function __clone() {}

    /**
     * Return the shared PDO connection.
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $cfg = require ROOT_PATH . 'config/database.php';

            // Override with local config if it exists
            $local = ROOT_PATH . 'config/database.local.php';
            if (file_exists($local)) {
                $cfg = array_merge($cfg, require $local);
            }

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $cfg['host'],
                $cfg['port'],
                $cfg['dbname'],
                $cfg['charset']
            );

            try {
                self::$instance = new PDO($dsn, $cfg['username'], $cfg['password'], $cfg['options']);
            } catch (PDOException $e) {
                // Never expose credentials in output
                throw new RuntimeException('Database connection failed: ' . $e->getMessage());
            }
        }

        return self::$instance;
    }

    /**
     * Convenience: prepare + execute in one call.
     * Returns the executed PDOStatement.
     */
    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
