<?php
session_start();
require_once '../config/database.php';

// Hanya bisa diakses oleh superadmin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: ../login.php');
    exit;
}

// Ambil semua admin (kecuali superadmin sendiri)
$stmt = $conn->prepare("SELECT * FROM users WHERE role IN ('admin', 'superadmin') AND id != ?");
$stmt->execute([$_SESSION['user_id']]);
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil semua file untuk observasi
$stmt = $conn->prepare("
    SELECT f.*, u.username as user_username, u.email as user_email 
    FROM files f 
    JOIN users u ON f.user_id = u.id 
    ORDER BY f.upload_date DESC
");
$stmt->execute();
$files = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Superadmin - Sistem Penyimpanan File</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="navbar">
        <h2>Selamat Datang, <?php echo $_SESSION['username']; ?> (Superadmin)</h2>
        <div>
            <a href="../logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <!-- Tabel Manajemen Admin (Sesuai "Otorisasi" di whiteboard) -->
        <div class="card">
            <h2>Manajemen Admin</h2>
            
            <div class="card" style="margin-bottom: 20px;">
                <h3>Tambah Admin Baru</h3>
                <form method="POST" action="add_admin.php" style="margin-top: 10px;">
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
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Tambah Admin
                    </button>
                </form>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($admins as $admin): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $admin['username']; ?></td>
                        <td><?php echo $admin['email']; ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $admin['role']; ?>">
                                <?php echo strtoupper($admin['role']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if($admin['role'] == 'admin'): ?>
                                <a href="delete_admin.php?id=<?php echo $admin['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Hapus admin ini?')">Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Tabel Observasi File (Sesuai "Cek" di whiteboard) -->
        <div class="card">
            <h2>Observasi File (Semua User)</h2>
            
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($files as $file): 
                            $file_size = number_format($file['file_size'] / 1024, 2) . ' KB';
                            if($file['file_size'] > 1024 * 1024) {
                                $file_size = number_format($file['file_size'] / (1024 * 1024), 2) . ' MB';
                            }
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <strong><?php echo $file['user_username']; ?></strong><br>
                                <small style="color: #666;"><?php echo $file['user_email']; ?></small>
                            </td>
                            <td>
                                <div class="file-info">
                                    <span class="file-icon">📄</span>
                                    <?php echo $file['filename']; ?>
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
                                    <a href="../admin/approve.php?id=<?php echo $file['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                                    <a href="../admin/reject.php?id=<?php echo $file['id']; ?>" class="btn btn-sm btn-danger">Reject</a>
                                <?php else: ?>
                                    <span class="btn btn-sm btn-info" disabled><?php echo ucfirst($file['status']); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #999; padding: 20px;">
                    Belum ada file yang diupload.
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>