<?php
// ============================================================
// app/core/Database.php
// PDO Singleton — one connection reused for the whole request
// ============================================================

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log and show a clean error — never expose credentials
            self::logError($e->getMessage());
            die(self::connectionErrorPage());
        }
    }

    // Prevent cloning and unserialization
    private function __clone() {}
    public function __wakeup() { throw new \Exception("Cannot unserialize singleton."); }

    // ── Get the singleton instance ───────────────────────────
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // ── Return raw PDO connection ─────────────────────────────
    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    // ── Execute a query with bindings, return PDOStatement ───
    public function query(string $sql, array $params = []): \PDOStatement
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            self::logError("Query error: " . $e->getMessage() . " | SQL: $sql");
            throw $e;
        }
    }

    // ── SELECT — returns array of objects ────────────────────
    public function select(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    // ── SELECT single row ─────────────────────────────────────
    public function selectOne(string $sql, array $params = []): ?object
    {
        $result = $this->query($sql, $params)->fetch();
        return $result ?: null;
    }

    // ── INSERT — returns last insert ID ──────────────────────
    public function insert(string $sql, array $params = []): int
    {
        $this->query($sql, $params);
        return (int) $this->pdo->lastInsertId();
    }

    // ── UPDATE / DELETE — returns affected rows ───────────────
    public function execute(string $sql, array $params = []): int
    {
        return $this->query($sql, $params)->rowCount();
    }

    // ── BEGIN / COMMIT / ROLLBACK ─────────────────────────────
    public function beginTransaction(): void   { $this->pdo->beginTransaction(); }
    public function commit(): void             { $this->pdo->commit(); }
    public function rollback(): void           { $this->pdo->rollBack(); }

    // ── Count helper ──────────────────────────────────────────
    public function count(string $table, string $where = '1', array $params = []): int
    {
        $row = $this->selectOne("SELECT COUNT(*) AS total FROM `$table` WHERE $where", $params);
        return (int) ($row->total ?? 0);
    }

    // ── Log DB errors ─────────────────────────────────────────
    private static function logError(string $message): void
    {
        $logFile = LOG_PATH . '/db_errors.log';
        $entry   = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
        @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    // ── Friendly error page for DB connection failure ─────────
    private static function connectionErrorPage(): string
    {
        return '<!DOCTYPE html><html><head><title>Database Error</title>
        <style>body{font-family:sans-serif;text-align:center;padding:60px;background:#f8d7da;}
        h1{color:#721c24;}p{color:#555;}</style></head><body>
        <h1>&#9888; Database Connection Failed</h1>
        <p>The system could not connect to the database.<br>
        Please ensure MySQL is running in XAMPP and <code>config.php</code> is correct.</p>
        </body></html>';
    }
}
