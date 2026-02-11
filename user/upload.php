<?php
// ============================================
// HALAMAN UPLOAD FILE
// ============================================

session_start();
require_once '../config/database.php';

// Validasi login
if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Proses upload
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_FILES['file'])) {
        $file = $_FILES['file'];
        $filename = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        $file_type = $file['type'];
        
        // Validasi ukuran file (max 10MB)
        if($file_size > 10 * 1024 * 1024) {
            $error = 'File terlalu besar! Maksimal 10MB';
        } else {
            // Buat folder uploads jika belum ada
            if(!is_dir('../uploads')) {
                mkdir('../uploads', 0777, true);
            }
            
            // Generate nama file unik
            $file_extension = pathinfo($filename, PATHINFO_EXTENSION);
            $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
            $file_path = '../uploads/' . $new_filename;
            
            // Pindahkan file
            if(move_uploaded_file($file_tmp, $file_path)) {
                $stmt = $conn->prepare("INSERT INTO files (user_id, filename, file_path, file_size, file_type) VALUES (?, ?, ?, ?, ?)");
                
                if($stmt->execute([$user_id, $filename, $file_path, $file_size, $file_type])) {
                    $success = 'File berhasil diupload! Menunggu persetujuan admin.';
                } else {
                    $error = 'Terjadi kesalahan saat menyimpan data!';
                    unlink($file_path); // Hapus file jika gagal simpan ke database
                }
            } else {
                $error = 'Gagal mengupload file!';
            }
        }
    } else {
        $error = 'Pilih file terlebih dahulu!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload File - Sistem Penyimpanan File</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js"></script>
</head>
<body>
    <div class="navbar">
        <h2>📤 Upload File</h2>
        <div>
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="../logout.php">🚪 Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="card">
            <h2>Upload File Baru</h2>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="upload-area" onclick="document.getElementById('file-input').click()">
                <div style="font-size: 64px;">📁</div>
                <p style="margin-top: 10px; font-size: 18px;">Klik untuk memilih file</p>
                <p style="color: #999; font-size: 14px;">atau drag & drop file disini</p>
                <input type="file" id="file-input" name="file" style="display: none;" onchange="document.getElementById('file-name').textContent = this.files[0].name">
            </div>
            
            <form method="POST" enctype="multipart/form-data" action="">
                <div class="form-group">
                    <label for="file-input">Pilih File:</label>
                    <input type="file" id="file-input" name="file" required onchange="validateFileSize(this)">
                    <small id="file-name" style="color: #667eea; display: block; margin-top: 5px;"></small>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    📤 Upload File
                </button>
            </form>
            
            <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 5px;">
                <h3 style="margin-bottom: 15px;">📋 Informasi:</h3>
                <ul style="color: #666; line-height: 2;">
                    <li>Format file: Semua jenis file diperbolehkan</li>
                    <li>Ukuran maksimal: 10MB</li>
                    <li>File akan diproses oleh admin sebelum dapat diakses</li>
                    <li>Status file: Pending → Approved/Rejected</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>