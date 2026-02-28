<?php
session_start();
require_once "../config/database.php";

// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Konek ke database via class Database (menghasilkan PDO)
$db = new Database();
$conn = $db->connect();

// Ambil data pengguna (safe)
$stmt = $conn->prepare("SELECT id, username, role, created_at FROM users ORDER BY id DESC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna - TestingLSP1</title>
    <link rel="stylesheet" href="../assets/css/style.css">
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
            <h2>👥 Data Pengguna</h2>
            <div class="user-info">
                <span>👋 <?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
        </div>

        <div style="margin-top: 80px;">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Tanggal Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td><?= htmlspecialchars($u['id']) ?></td>
                                    <td><?= htmlspecialchars($u['username']) ?></td>
                                    <td><?= htmlspecialchars($u['role']) ?></td>
                                    <td><?= htmlspecialchars($u['created_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center; color:#aaa;">Belum ada pengguna.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
