<?php
session_start();
require_once '../config/database.php';

// Hanya bisa diakses oleh superadmin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: ../login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Validasi
    if(empty($username) || empty($email) || empty($password)) {
        header('Location: dashboard.php?error=empty_fields');
        exit;
    }
    
    // Cek username/email sudah ada
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    
    if($stmt->rowCount() > 0) {
        header('Location: dashboard.php?error=exists');
        exit;
    }
    
    // Simpan ke database
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
    
    if($stmt->execute([$username, $email, $hashed_password])) {
        header('Location: dashboard.php?success=added');
        exit;
    } else {
        header('Location: dashboard.php?error=failed');
        exit;
    }
}

header('Location: dashboard.php');
exit;
?>