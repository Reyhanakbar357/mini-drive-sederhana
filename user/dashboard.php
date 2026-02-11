<?php
// ============================================
// DASHBOARD USER
// ============================================

session_start();
require_once '../config/database.php';

// Validasi login
if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Sistem Penyimpanan File</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="navbar">
        <h2>📁 Sistem Penyimpanan File</h2>
        <div>
            <a href="upload.php">📤 Upload File</a>
            <a href="../logout.php">🚪 Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="card">
            <h2>Selamat Datang, <?php echo $username; ?> (User)</h2>
            
            <?php
            // Ambil semua file user
            $stmt = $conn->prepare("SELECT * FROM files WHERE user_id = ? ORDER BY upload_date DESC");
            $stmt->execute([$user_id]);
            $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            
            <?php if(count($files) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama File</th>
                            <th>Ukuran</th>
                            <th>Tipe</th>
                            <th>Tanggal Upload</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($files as $file): 
                            $file_size = number_format($file['file_size'] / 1024, 2) . ' KB';
                            if($file['file_size'] > 1024 * 1024) {
                                $file_size = number_format($file['file_size'] / (1024 * 1024), 2) . ' MB';
                            }
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <div class="file-info">
                                    <span class="file-icon">📄</span>
                                    <?php echo htmlspecialchars($file['filename']); ?>
                                </div>
                            </td>
                            <td><?php echo $file_size; ?></td>
                            <td><?php echo $file['file_type']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($file['upload_date'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $file['status']; ?>">
                                    <?php echo strtoupper($file['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="download.php?id=<?php echo $file['id']; ?>" 
                                   class="btn btn-sm btn-success">Download</a>
                                <a href="delete.php?id=<?php echo $file['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus file ini?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #999;">
                    <span style="font-size: 48px;">📭</span>
                    <h3 style="margin-top: 10px;">Belum ada file yang diupload</h3>
                    <p style="margin-top: 10px;">Silakan upload file pertama Anda</p>
                    <a href="upload.php" class="btn btn-primary" style="margin-top: 20px;">
                        Upload File Sekarang
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>