<?php
// ============================================
// HALAMAN DOWNLOAD FILE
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
    if(file_exists($file['file_path'])) {
        // Set header untuk download
        header('Content-Description: File Transfer');
        header('Content-Type: ' . $file['file_type']);
        header('Content-Disposition: attachment; filename="' . $file['filename'] . '"');
        header('Content-Length: ' . $file['file_size']);
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        
        // Baca dan kirim file
        readfile($file['file_path']);
        exit;
    } else {
        echo "<script>alert('File tidak ditemukan di server!'); window.location.href='dashboard.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('File tidak ditemukan atau Anda tidak memiliki akses!'); window.location.href='dashboard.php';</script>";
    exit;
}
?>