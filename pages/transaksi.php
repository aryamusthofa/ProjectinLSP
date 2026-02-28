<?php
session_start();
require_once "../config/database.php";

// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Koneksi ke database
$db = new Database();
$conn = $db->connect();

// Ambil data transaksi
$stmt = $conn->prepare("
    SELECT 
        t.id, 
        t.tanggal, 
        t.total_harga, 
        u.username AS pelanggan, 
        COUNT(dt.id) AS jumlah_item
    FROM transaksi t
    LEFT JOIN users u ON t.user_id = u.id
    LEFT JOIN detail_transaksi dt ON dt.transaksi_id = t.id
    GROUP BY t.id, t.tanggal, t.total_harga, u.username
    ORDER BY t.id DESC
");
$stmt->execute();
$transaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi - TestingLSP1</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Tambahan style tema gelap transparan */
        body {
            background: linear-gradient(135deg, #0a0a0a, #111);
            color: #e0e0e0;
            font-family: "Poppins", sans-serif;
        }
        .dashboard-container {
            display: flex;
            height: 100vh;
        }
        .sidebar {
            width: 220px;
            background: rgba(0, 0, 0, 0.8);
            padding: 20px;
            display: flex;
            flex-direction: column;
        }
        .sidebar a {
            text-decoration: none;
            color: #ccc;
            padding: 10px 0;
            transition: 0.2s;
        }
        .sidebar a:hover {
            color: #0ff;
            transform: translateX(4px);
        }
        .logout-btn {
            margin-top: auto;
            color: #f55;
            font-weight: bold;
        }
        .main-content {
            flex: 1;
            padding: 20px;
            background: rgba(20, 20, 20, 0.85);
            border-left: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(8px);
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            padding: 15px 20px;
            border-radius: 12px;
            color: #0ff;
        }
        .table-container {
            margin-top: 30px;
            overflow-x: auto;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            color: #eee;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        th {
            background: rgba(255, 255, 255, 0.1);
        }
        .btn {
            padding: 5px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }
        .edit-btn {
            background: #0ff2;
            color: #0ff;
        }
        .del-btn {
            background: #f002;
            color: #f55;
        }
        .btn:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>⚡ Panel Admin</h3>
        <a href="home.php">🏠 Dashboard</a>
        <a href="produk-list.php">📦 Data Produk</a>
        <a href="pengguna.php">👤 Data Pengguna</a>
        <a href="transaksi.php">💰 Transaksi</a>
        <a href="../auth/logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="navbar">
            <h2>💰 Data Transaksi</h2>
            <div class="user-info">
                <span>👋 <?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Jumlah Item</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($transaksi) > 0): ?>
                        <?php foreach ($transaksi as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['tanggal']) ?></td>
                                <td><?= htmlspecialchars($row['pelanggan'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['jumlah_item']) ?></td>
                                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="transaksi-detail.php?id=<?= $row['id'] ?>" class="btn edit-btn">Detail</a>
                                    <a href="transaksi-delete.php?id=<?= $row['id'] ?>" class="btn del-btn" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center; color:#aaa;">Belum ada transaksi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
