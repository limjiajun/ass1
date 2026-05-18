<?php
/**
 * Database.php — Singleton PDO wrapper
 * Provides a single shared PDO connection with consistent error handling.
 */
class Database {
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $cfg = require dirname(__DIR__) . '/config/database.php';
            $dsn = sprintf(
                'pgsql:host=%s;port=%s;dbname=%s',
                $cfg['host'], $cfg['port'], $cfg['dbname']
            );
            self::$instance = new PDO($dsn, $cfg['user'], $cfg['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            // Set search path to public schema
            self::$instance->exec("SET search_path TO public");
        }
        return self::$instance;
    }
}
