<?php
// ============================================
// HALAMAN UTAMA - REDIRECT BERDASARKAN ROLE
// ============================================

session_start();

// Redirect berdasarkan role
if(isset($_SESSION['user_id'])) {
    switch($_SESSION['role']) {
        case 'superadmin':
            header('Location: superadmin/dashboard.php');
            exit;
        case 'admin':
            header('Location: admin/dashboard.php');
            exit;
        default:
            header('Location: user/dashboard.php');
            exit;
    }
} else {
    header('Location: login.php');
    exit;
}
?>