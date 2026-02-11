<?php
// ============================================
// HALAMAN LOGIN
// ============================================

session_start();
require_once 'config/database.php';

// Jika sudah login, redirect ke dashboard
if(isset($_SESSION['user_id'])) {
    switch($_SESSION['role']) {
        case 'superadmin':
            header('Location: superadmin/dashboard.php');
            break;
        case 'admin':
            header('Location: admin/dashboard.php');
            break;
        default:
            header('Location: user/dashboard.php');
    }
    exit;
}

$error = '';
$success = '';

// Proses login
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // Redirect berdasarkan role
        switch($user['role']) {
            case 'superadmin':
                header('Location: superadmin/dashboard.php');
                break;
            case 'admin':
                header('Location: admin/dashboard.php');
                break;
            default:
                header('Location: user/dashboard.php');
        }
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Penyimpanan File</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="card" style="max-width: 400px; margin: 100px auto;">
            <h2 style="text-align: center; margin-bottom: 30px;">
                <span style="font-size: 48px;">📁</span><br>
                Sistem Penyimpanan File
            </h2>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required autofocus>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Login
                </button>
            </form>
            
            <p style="text-align: center; margin-top: 20px; color: #666;">
                Belum punya akun? <a href="register.php" style="color: #667eea; font-weight: bold;">Daftar</a>
            </p>
            
            <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                <h4 style="margin-bottom: 10px;">Informasi Akun Demo:</h4>
                <ul style="color: #666; line-height: 1.8; font-size: 13px;">
                    <li><strong>Superadmin:</strong> superadmin / super123</li>
                    <li><strong>Admin:</strong> admin / super123</li>
                    <li><strong>User:</strong> user / super123</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>