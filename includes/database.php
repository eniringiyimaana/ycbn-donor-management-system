<?php
/**
 * YCBN Donor Management System - Database Class
 * PDO wrapper with prepared statements
 * PHP 8.5+ Compatible
 */

if (!defined('YCBN_DMS')) {
    define('YCBN_DMS', true);
}

require_once __DIR__ . '/config.php';

class Database {
    private static ?PDO $instance = null;
    
    /**
     * Get PDO instance (singleton)
     */
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                
                // PHP 8.5+ compatibility for MYSQL_ATTR_INIT_COMMAND
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                
                // Handle PHP 8.5+ deprecation
                if (defined('\PDO\MYSQL_ATTR_INIT_COMMAND')) {
                    $options[\PDO\MYSQL_ATTR_INIT_COMMAND] = "SET NAMES " . DB_CHARSET . " COLLATE utf8mb4_unicode_ci";
                } elseif (defined('PDO::MYSQL_ATTR_INIT_COMMAND')) {
                    // Fallback for older PHP versions
                    $options[PDO::MYSQL_ATTR_INIT_COMMAND] = "SET NAMES " . DB_CHARSET . " COLLATE utf8mb4_unicode_ci";
                }
                
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                error_log("Database connection failed: " . $e->getMessage());
                die("Database connection failed. Please check your configuration.");
            }
        }
        return self::$instance;
    }
    
    /**
     * Prevent cloning and unserialization
     */
    private function __clone() {}
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
    
    /**
     * Execute a SELECT query with prepared statement
     */
    public static function select(string $sql, array $params = []): array {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Execute a SELECT query and return single row
     */
    public static function selectOne(string $sql, array $params = []): ?array {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }
    
    /**
     * Execute INSERT query and return last insert ID
     */
    public static function insert(string $sql, array $params = []): int {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return (int) self::getInstance()->lastInsertId();
    }
    
    /**
     * Execute UPDATE/DELETE query and return affected rows
     */
    public static function execute(string $sql, array $params = []): int {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
    
    /**
     * Get count from table with optional WHERE clause
     */
    public static function count(string $table, string $where = '', array $params = []): int {
        $sql = "SELECT COUNT(*) FROM {$table}";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
    
    /**
     * Get sum of a column
     */
    public static function sum(string $table, string $column, string $where = '', array $params = []): float {
        $sql = "SELECT COALESCE(SUM({$column}), 0) FROM {$table}";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return (float) $stmt->fetchColumn();
    }
    
    /**
     * Begin transaction
     */
    public static function beginTransaction(): bool {
        return self::getInstance()->beginTransaction();
    }
    
    /**
     * Commit transaction
     */
    public static function commit(): bool {
        return self::getInstance()->commit();
    }
    
    /**
     * Rollback transaction
     */
    public static function rollBack(): bool {
        return self::getInstance()->rollBack();
    }
    
    /**
     * Check if in transaction
     */
    public static function inTransaction(): bool {
        return self::getInstance()->inTransaction();
    }
    
    /**
     * Get paginated results
     * 
     * This method handles complex queries including subqueries, joins, 
     * and nested SELECT statements properly.
     * 
     * @param string $sql The SQL query with SELECT statement
     * @param array $params Parameters for prepared statement
     * @param int $page Current page number (1-based)
     * @param int $perPage Number of items per page
     * @return array Paginated results with metadata
     */
    public static function paginate(
        string $sql, 
        array $params = [], 
        int $page = 1, 
        int $perPage = DEFAULT_PAGE_SIZE
    ): array {
        $offset = ($page - 1) * $perPage;
        
        // ============================================
        // COUNT QUERY - Get total records
        // ============================================
        // Remove ORDER BY clause for count query
        $countSql = $sql;
        $countSql = preg_replace('/\s+ORDER\s+BY\s+.*$/si', '', $countSql);
        
        // Remove LIMIT clause if present
        $countSql = preg_replace('/\s+LIMIT\s+.*$/si', '', $countSql);
        
        // Wrap the entire query as a subquery for accurate counting
        // This handles any complexity including subqueries, joins, etc.
        $countSql = "SELECT COUNT(*) FROM ({$countSql}) as paginate_count_table";
        
        // Execute count query
        $countStmt = self::getInstance()->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();
        
        // ============================================
        // DATA QUERY - Get paginated records
        // ============================================
        // Add LIMIT and OFFSET to the original query
        $dataSql = $sql . " LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
        
        $stmt = self::getInstance()->prepare($dataSql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        // ============================================
        // Return paginated result
        // ============================================
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => (int) ceil($total / $perPage),
            'hasNext' => ($page * $perPage) < $total,
            'hasPrev' => $page > 1,
            'offset' => $offset,
            'from' => $total > 0 ? $offset + 1 : 0,
            'to' => $total > 0 ? min($offset + $perPage, $total) : 0
        ];
    }
    
    /**
     * Get paginated results with custom count query (optimized for complex queries)
     * 
     * Use this when you need to optimize the count query for performance.
     * 
     * @param string $sql The SQL query with SELECT statement
     * @param string $countSql Custom COUNT query (without ORDER BY)
     * @param array $params Parameters for prepared statement
     * @param int $page Current page number (1-based)
     * @param int $perPage Number of items per page
     * @return array Paginated results with metadata
     */
    public static function paginateWithCount(
        string $sql,
        string $countSql,
        array $params = [],
        int $page = 1,
        int $perPage = DEFAULT_PAGE_SIZE
    ): array {
        $offset = ($page - 1) * $perPage;
        
        // Execute count query
        $countStmt = self::getInstance()->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();
        
        // Add LIMIT and OFFSET to the data query
        $dataSql = $sql . " LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
        
        $stmt = self::getInstance()->prepare($dataSql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => (int) ceil($total / $perPage),
            'hasNext' => ($page * $perPage) < $total,
            'hasPrev' => $page > 1,
            'offset' => $offset,
            'from' => $total > 0 ? $offset + 1 : 0,
            'to' => $total > 0 ? min($offset + $perPage, $total) : 0
        ];
    }
    
    /**
     * Escape a string for safe use in LIKE queries
     */
    public static function escapeLike(string $value): string {
        return str_replace(['%', '_'], ['\\%', '\\_'], $value);
    }
    
    /**
     * Build a WHERE clause from an array of conditions
     */
    public static function buildWhere(array $conditions, string $operator = 'AND'): string {
        if (empty($conditions)) {
            return '';
        }
        return ' WHERE ' . implode(" {$operator} ", $conditions);
    }
    
    /**
     * Get the last inserted ID
     */
    public static function lastInsertId(): int {
        return (int) self::getInstance()->lastInsertId();
    }
}