<?php
/**
 * Configuration File
 * Database connection and system constants
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ukk_peminjaman_alat');

// System Configuration
define('BASE_URL', 'http://localhost/ukk-restu/');
define('APP_NAME', 'LOGIN APP');
define('APP_VERSION', '2.1.0');

// Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Koneksi Database Gagal: " . $conn->connect_error);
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
