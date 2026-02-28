<?php
session_start();
require_once "../config/database.php";
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();
$produk = $conn->query("SELECT * FROM produk ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk - TestingLSP1</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>🛠 Panel Admin</h3>
        <a href="home.php">🏠 Dashboard</a>
        <a href="produk-list.php">📦 Data Produk</a>
        <a href="pengguna.php">👤 Data Pengguna</a>
        <a href="transaksi.php">💰 Transaksi</a>
        <!-- <a href="produk-detail.php?id=<?= $row['id'] ?>" class="btn add-btn">Detail</a> -->
        <a href="../auth/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="navbar">
            <h2>📦 Data Produk</h2>
            <div class="user-info">
                <span>👋 <?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
        </div>

        <div style="margin-top: 80px;">
            <a href="produk-add.php" class="btn add-btn">+ Tambah Produk</a>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($produk) > 0): ?>
                            <?php foreach ($produk as $row): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                                <td><?= htmlspecialchars($row['kategori']) ?></td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                <td><?= $row['stok'] ?></td>
                                <td>
                                    <a href="produk-edit.php?id=<?= $row['id'] ?>" class="btn edit-btn">Edit</a>
                                    <a href="produk-delete.php?id=<?= $row['id'] ?>" class="btn del-btn" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center; color:#aaa;">Belum ada produk ditambahkan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
