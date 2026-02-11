<?php
// ============================================
// HALAMAN DELETE FILE
// ============================================

session_start();
require_once '../config/database.php';

// Validasi login
if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$file_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Ambil data file
$stmt = $conn->prepare("SELECT * FROM files WHERE id = ? AND user_id = ?");
$stmt->execute([$file_id, $user_id]);
$file = $stmt->fetch(PDO::FETCH_ASSOC);

if($file) {
    // Hapus file dari server
    if(file_exists($file['file_path'])) {
        unlink($file['file_path']);
    }
    
    // Hapus dari database
    $stmt = $conn->prepare("DELETE FROM files WHERE id = ?");
    $stmt->execute([$file_id]);
    
    header('Location: dashboard.php?msg=deleted');
    exit;
} else {
    header('Location: dashboard.php?msg=error');
    exit;
}
?>