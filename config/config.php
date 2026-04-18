<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'proud_foundation');

// Site Configuration
define('SITE_NAME', 'PROUD FOUNDATION');
define('SITE_URL', 'http://localhost/proud_foundation/');
define('ADMIN_EMAIL', 'proudfoundation23@gmail.com');

// Security
define('SESSION_TIMEOUT', 3600);
define('PASSWORD_MIN_LENGTH', 8);

// Create database connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (!$conn->select_db(DB_NAME)) {
        $createDbSql = "CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
        if (!$conn->query($createDbSql)) {
            die("Database creation failed: " . $conn->error);
        }

        if (!$conn->select_db(DB_NAME)) {
            die("Unable to select database " . DB_NAME . ": " . $conn->error);
        }
    }

    $conn->set_charset("utf8mb4");

    ensure_database_schema();
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function for secure output
function escape($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Helper function for database queries
function query($sql, $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Query preparation failed: " . $conn->error . "\nSQL: " . $sql);
    }

    if ($params) {
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) $types .= 'i';
            elseif (is_float($param)) $types .= 'd';
            else $types .= 's';
        }
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result();
}

function execute($sql, $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Statement preparation failed: " . $conn->error . "\nSQL: " . $sql);
    }

    if ($params) {
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) $types .= 'i';
            elseif (is_float($param)) $types .= 'd';
            else $types .= 's';
        }
        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        die("Statement execution failed: " . $stmt->error . "\nSQL: " . $sql);
    }

    return $stmt;
}

function is_admin() {
    return isset($_SESSION['user_id'], $_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function require_admin() {
    if (!is_admin()) {
        header('Location: ' . SITE_URL . 'admin/login.php');
        exit;
    }
}

function ensure_database_schema() {
    global $conn;

    $requiredTables = ['statistics', 'donations', 'volunteers', 'news', 'contact_messages', 'admin_users', 'users', 'programs'];
    $missingTables = [];

    foreach ($requiredTables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($table) . "'");
        if (!$result || $result->num_rows === 0) {
            $missingTables[] = $table;
        }
    }

    if (!empty($missingTables)) {
        $sqlPath = __DIR__ . '/../Database.sql';
        if (file_exists($sqlPath)) {
            import_sql_file($sqlPath);
        } else {
            create_missing_tables($missingTables);
        }
    }
}

function import_sql_file($filePath) {
    global $conn;

    $sql = file_get_contents($filePath);
    if ($sql === false) {
        die("Unable to read SQL file: " . $filePath);
    }

    $lines = explode(PHP_EOL, $sql);
    $statement = '';

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '--') === 0 || strpos($trimmed, '#') === 0) {
            continue;
        }

        $statement .= $line . PHP_EOL;

        if (substr(trim($line), -1) === ';') {
            $safeStatement = preg_replace('/CREATE\s+DATABASE\s+(`?\w+`?)\s*;/i', 'CREATE DATABASE IF NOT EXISTS $1;', $statement);
            $safeStatement = preg_replace('/CREATE\s+TABLE\s+(IF\s+NOT\s+EXISTS\s+)?(`?\w+`?)/i', 'CREATE TABLE IF NOT EXISTS $2', $safeStatement);
            $result = $conn->multi_query($safeStatement);

            if ($result === false) {
                $errorCode = $conn->errno;
                if (!in_array($errorCode, [1007, 1050], true)) {
                    die("SQL import failed: " . $conn->error . "\nStatement: " . $safeStatement);
                }
            }

            while ($conn->more_results() && $conn->next_result()) {
                // flush results
            }

            $statement = '';
        }
    }
}

function create_missing_tables($tables) {
    global $conn;

    foreach ($tables as $table) {
        switch ($table) {
            case 'statistics':
                $conn->query("CREATE TABLE IF NOT EXISTS statistics (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    orphans_helped INT DEFAULT 0,
                    trees_planted INT DEFAULT 0,
                    students_educated INT DEFAULT 0,
                    disabled_assisted INT DEFAULT 0,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $conn->query("INSERT INTO statistics (orphans_helped, trees_planted, students_educated, disabled_assisted) VALUES (500, 500000, 5000, 1200)");
                break;
            case 'donations':
                $conn->query("CREATE TABLE IF NOT EXISTS donations (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    donor_name VARCHAR(100) NOT NULL,
                    email VARCHAR(100),
                    phone VARCHAR(20),
                    amount DECIMAL(10,2) NOT NULL,
                    donation_type ENUM('one-time', 'monthly') DEFAULT 'one-time',
                    payment_method VARCHAR(50),
                    message TEXT,
                    is_anonymous BOOLEAN DEFAULT FALSE,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                break;
            case 'volunteers':
                $conn->query("CREATE TABLE IF NOT EXISTS volunteers (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    full_name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) UNIQUE NOT NULL,
                    phone VARCHAR(20),
                    skills TEXT,
                    availability VARCHAR(50),
                    experience TEXT,
                    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                break;
            case 'news':
                $conn->query("CREATE TABLE IF NOT EXISTS news (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(255) NOT NULL,
                    content TEXT,
                    category VARCHAR(50),
                    image_url VARCHAR(255),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                break;
            case 'contact_messages':
                $conn->query("CREATE TABLE IF NOT EXISTS contact_messages (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL,
                    subject VARCHAR(200),
                    message TEXT NOT NULL,
                    is_read BOOLEAN DEFAULT FALSE,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                break;
            case 'admin_users':
                $conn->query("CREATE TABLE IF NOT EXISTS admin_users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    full_name VARCHAR(100),
                    email VARCHAR(100),
                    role ENUM('admin', 'editor') DEFAULT 'editor',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                break;
            case 'users':
                $conn->query("CREATE TABLE IF NOT EXISTS users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    full_name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                break;
            case 'programs':
                $conn->query("CREATE TABLE IF NOT EXISTS programs (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(200) NOT NULL,
                    category ENUM('orphans', 'disability', 'environment', 'education') NOT NULL,
                    description TEXT,
                    image_url VARCHAR(255),
                    beneficiaries INT DEFAULT 0,
                    status ENUM('active', 'completed') DEFAULT 'active',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                break;
        }
    }
}
?>