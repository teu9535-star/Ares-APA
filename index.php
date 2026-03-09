<?php
require_once 'config/config.php';

// Simple Routing Logic
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Handle Auth Pages separately
if ($page == 'login' || $page == 'logout') {
    include "modules/auth/$page.php";
    exit();
}

// Global Protection (Must login for other pages)
check_login();

// Build Layout
include 'includes/header.php';
include 'includes/sidebar.php';

echo '<main class="content-wrapper">';
switch ($page) {
    case 'home':
        if (isset($_GET['msg']) && $_GET['msg'] == 'access_denied') {
            echo '<div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f87171;">
                    <i class="fas fa-exclamation-triangle"></i> Akses Ditolak! Anda tidak memiliki izin untuk halaman tersebut.
                  </div>';
        }
        include 'views/dashboard.php';
        break;
    
    // User Module (Admin Only)
    case 'user':
        check_role(['admin']);
        include 'modules/user/index.php';
        break;
        
    // Alat Module
    case 'alat':
        // Admin: CRUD, Peminjam: View Only
        if ($_SESSION['role'] == 'petugas') {
            echo "Akses Ditolak"; 
        } else {
            include 'modules/alat/index.php';
        }
        break;

    // Kategori Module (Admin Only)
    case 'kategori':
        check_role(['admin']);
        include 'modules/kategori/index.php';
        break;

    // Peminjaman Module
    case 'peminjaman':
        include 'modules/peminjaman/index.php';
        break;

    // Pengembalian Module
    case 'pengembalian':
        include 'modules/pengembalian/index.php';
        break;

    // Laporan Module (Petugas Only)
    case 'laporan':
        check_role(['petugas']);
        include 'modules/laporan/index.php';
        break;

    // Log (Admin Only)
    case 'log':
        check_role(['admin']);
        include 'modules/log/index.php';
        break;

    default:
        include 'views/404.php';
        break;
}
echo '</main>';

include 'includes/footer.php';
?>
