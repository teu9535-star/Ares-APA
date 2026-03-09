<?php
/**
 * Configuration File
 * Database connection and system constants
 */

// Database Configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'ukk_peminjaman_alat');
define('DB_PORT', getenv('DB_PORT') ?: 3306);

// System Configuration
$is_https = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || 
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
$protocol = $is_https ? 'https' : 'http';
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$base_dir = str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
$default_base_url = $protocol . '://' . $host . $base_dir;

define('BASE_URL', getenv('BASE_URL') ?: $default_base_url);
define('APP_NAME', 'LOGIN APP');
define('APP_VERSION', '2.1.0');

// Database Connection
try {
    $conn = mysqli_init();
    
    // Enable SSL for external database connections (like Aiven)
    $flags = (DB_HOST !== 'localhost' && DB_HOST !== '127.0.0.1') ? MYSQLI_CLIENT_SSL : 0;
    
    if (!$conn->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT, null, $flags)) {
        die("Koneksi Database Gagal: " . mysqli_connect_error());
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Helper Function for Activities Log
 */
function log_aktivitas($id_user, $aktivitas) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO log_aktivitas (id_user, aktivitas) VALUES (?, ?)");
    $stmt->bind_param("is", $id_user, $aktivitas);
    $stmt->execute();
    $stmt->close();
}

/**
 * Helper Function for Auth Check
 */
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "index.php?page=login");
        exit();
    }
}

/**
 * Helper Function for Role Check
 */
function check_role($roles = []) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $roles)) {
        header("Location: index.php?page=home&msg=access_denied");
        exit();
    }
}
?>
