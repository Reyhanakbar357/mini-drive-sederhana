<?php
session_start();
require_once '../config/database.php';

// Hanya bisa diakses oleh superadmin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: ../login.php');
    exit;
}

if(isset($_GET['id'])) {
    $admin_id = $_GET['id'];
    
    // Pastikan tidak menghapus superadmin sendiri
    if($admin_id == $_SESSION['user_id']) {
        header('Location: dashboard.php?error=self_delete');
        exit;
    }
    
    // Hapus admin
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'admin'");
    $stmt->execute([$admin_id]);
    
    header('Location: dashboard.php?success=deleted');
    exit;
}

header('Location: dashboard.php');
exit;
?>