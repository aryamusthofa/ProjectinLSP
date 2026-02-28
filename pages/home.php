<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - TestingLSP1</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
    </style>
</head>
<body>

<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>🛠 Menu</h3>
        <a href="home.php">🏠 Dashboard</a>
        <a href="produk-list.php">📦 Data Produk</a>
        <a href="#">👤 Data Pengguna</a>
        <a href="#">💰 Transaksi</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="navbar">
            <h2>Dashboard</h2>
            <div class="user-info">
                <span>👋 Halo, <b><?php echo $_SESSION['username']; ?></b></span>
                <a href="../auth/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-box">
                <h3>25</h3>
                <p>Data Produk</p>
            </div>
            <div class="stat-box">
                <h3>12</h3>
                <p>Data Pengguna</p>
            </div>
            <div class="stat-box">
                <h3>40</h3>
                <p>Transaksi</p>
            </div>
            <div class="stat-box">
                <h3>Rp 3.500.000</h3>
                <p>Total Penjualan</p>
            </div>
        </div>
    </div>

</div>

</body>
</html>
