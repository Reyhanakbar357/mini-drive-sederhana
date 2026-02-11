<?php
// ============================================
// DASHBOARD ADMIN - HANYA OBSERVASI & Otorisasi
// ============================================

session_start();
require_once '../config/database.php';

// Validasi login dan role
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Penyimpanan File</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="navbar">
        <!-- PERBAIKAN: Ditampilkan sebagai Admin, bukan User -->
        <h2>📁 Sistem Penyimpanan File (Admin)</h2>
        <div>
            <a href="../logout.php">🚪 Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php
        // Ambil semua file dari semua user
        $stmt = $conn->prepare("
            SELECT f.*, u.username as user_username, u.email as user_email 
            FROM files f 
            JOIN users u ON f.user_id = u.id 
            ORDER BY f.upload_date DESC
        ");
        $stmt->execute();
        $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <!-- Tabel Observasi Semua File User -->
        <div class="card">
            <h2>Observasi Semua File yang Diupload User</h2>
            <p style="color: #666; margin-bottom: 20px;">
                Total file: <strong><?php echo count($files); ?></strong>
            </p>
            
            <?php if(count($files) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>User</th>
                            <th>Nama File</th>
                            <th>Ukuran</th>
                            <th>Tipe</th>
                            <th>Tanggal Upload</th>
                            <th>Status</th>
                            <th>Aksi Otorisasi</th>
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
                                <strong><?php echo htmlspecialchars($file['user_username']); ?></strong><br>
                                <small style="color: #666;"><?php echo $file['user_email']; ?></small>
                            </td>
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
                                <?php if($file['status'] == 'pending'): ?>
                                    <a href="approve.php?id=<?php echo $file['id']; ?>" 
                                       class="btn btn-sm btn-success"
                                       onclick="return confirm('Approve file ini?')">Approve</a>
                                    <a href="reject.php?id=<?php echo $file['id']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Reject file ini?')">Reject</a>
                                <?php else: ?>
                                    <span class="btn btn-sm btn-info" disabled>Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #999;">
                    <span style="font-size: 48px;">📭</span>
                    <h3 style="margin-top: 10px;">Belum ada file yang diupload</h3>
                    <p style="color: #666;">Tunggu user mengupload file</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Informasi Penting -->
        <div class="card" style="background: #e8f5e9; border-left: 4px solid #4CAF50;">
            <h3 style="color: #4CAF50;">💡 Informasi Penting</h3>
            <ul style="color: #666; line-height: 1.8; margin-top: 10px;">
                <li><strong>Admin hanya bisa observasi & otorisasi file user</strong></li>
                <li>Tidak ada tombol upload file di dashboard admin</li>
                <li>Semua file user harus menunggu otorisasi admin</li>
                <li>File yang diapprove akan langsung tersedia untuk user</li>
            </ul>
        </div>
    </div>
</body>
</html>