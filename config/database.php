<?php
/**
 * Database Configuration & Connection Handler
 * 
 * Secure PDO connection using prepared statements and environment defaults.
 * Provides resilient error handling without leaking sensitive credentials.
 */

// Load custom .env if exists in root
if (file_exists(__DIR__ . '/../.env')) {
    $envLines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($envLines as $line) {
        $line = trim($line);
        if ($line && strpos($line, '#') !== 0 && strpos($line, '=') !== false) {
            list($key, $val) = explode('=', $line, 2);
            $key = trim($key);
            $val = trim($val, " \t\n\r\0\x0B\"'");
            if (!getenv($key)) {
                putenv("{$key}={$val}");
                $_ENV[$key] = $val;
            }
        }
    }
}

// Database configuration settings
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'portfolio_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Get the PDO Database Connection instance
 * 
 * @return PDO|null Returns PDO instance or null on connection failure
 */
function getDbConnection(): ?PDO {
    static $pdo = null;
    
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = sprintf(
        "mysql:host=%s;port=%s;dbname=%s;charset=%s",
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_TIMEOUT            => 3, // Fast fail if MySQL is offline
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // Log error securely to server error log without displaying credentials to visitors
        error_log("Portfolio DB Connection Error: " . $e->getMessage());
        return null;
    }
}

/**
 * Check if the database connection is currently active and healthy
 * 
 * @return array Status array with boolean 'connected' and safe message
 */
function checkDatabaseStatus(): array {
    $db = getDbConnection();
    if ($db) {
        return [
            'connected' => true,
            'message'   => 'Database connected successfully.'
        ];
    }
    return [
        'connected' => false,
        'message'   => 'Database connection currently unavailable. Please verify MySQL service in XAMPP and ensure portfolio_db is imported.'
    ];
}
