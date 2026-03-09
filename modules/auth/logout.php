<?php
if (isset($_SESSION['user_id'])) {
    log_aktivitas($_SESSION['user_id'], "Logout dari sistem");
}
session_destroy();
header("Location: " . BASE_URL . "index.php?page=login");
exit();
?>
