<?php
// ============================================
// HALAMAN REJECT FILE
// ============================================

session_start();
require_once '../config/database.php';

// Validasi login dan role
if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    header('Location: ../login.php');
    exit;
}

$file_id = $_GET['id'] ?? 0;

// Update status file
$stmt = $conn->prepare("UPDATE files SET status = 'rejected' WHERE id = ?");
$stmt->execute([$file_id]);

header('Location: dashboard.php?msg=rejected');
exit;
?>