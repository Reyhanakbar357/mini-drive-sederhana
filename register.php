<?php
// ============================================
// HALAMAN REGISTER USER
// ============================================

session_start();
require_once 'config/database.php';

// Jika sudah login, redirect
if(isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// Proses registrasi
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role']; // Ambil role dari form
    
    // Validasi password
    if($password !== $confirm_password) {
        $error = 'Password tidak sama!';
    } else {
        // Validasi role
        $allowed_roles = ['user', 'admin', 'superadmin'];
        if (!in_array($role, $allowed_roles)) {
            $error = 'Role tidak valid!';
        } else {
            // Cek username/email sudah ada
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            
            if($stmt->rowCount() > 0) {
                $error = 'Username atau email sudah terdaftar!';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Simpan ke database dengan created_at
                $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, created_at) 
                                        VALUES (?, ?, ?, ?, NOW())");
                
                if($stmt->execute([$username, $email, $hashed_password, $role])) {
                    $success = 'Registrasi berhasil! Silakan login.';
                } else {
                    $error = 'Terjadi kesalahan saat registrasi!';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Penyimpanan File</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="card" style="max-width: 500px; margin: 100px auto;">
            <h2 style="text-align: center;">Register User Baru</h2>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required minlength="6">
                    <small style="color: #666; display: block; margin-top: 5px;">
                        Minimal 6 karakter
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" required minlength="6">
                </div>
                
                <!-- Tambahkan form pilihan role -->
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                        <option value="superadmin">Super Admin</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Daftar
                </button>
            </form>
            
            <p style="text-align: center; margin-top: 15px;">
                Sudah punya akun? <a href="login.php">Login</a>
            </p>
        </div>
    </div>
</body>
</html>