<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID produk tidak valid!'); window.location='produk-list.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produk) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='produk-list.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk - <?= htmlspecialchars($produk['nama_produk']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background: radial-gradient(circle at center, #0a0a0a 0%, #000 100%);
            color: #f5f5f5;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 60px 0;
        }

        .detail-container {
            width: 700px;
            background: rgba(20, 20, 20, 0.65);
            border: 1px solid rgba(0, 194, 255, 0.2);
            border-radius: 20px;
            backdrop-filter: blur(14px);
            box-shadow: 0 0 25px rgba(0, 194, 255, 0.1);
            padding: 35px;
            animation: fadeIn 0.8s ease;
        }

        .detail-container img {
            width: 100%;
            border-radius: 15px;
            object-fit: cover;
            margin-bottom: 20px;
            box-shadow: 0 0 15px rgba(0, 194, 255, 0.2);
        }

        h2 {
            color: #00c2ff;
            text-align: center;
            margin-bottom: 10px;
            text-shadow: 0 0 5px #00c2ff;
        }

        .info {
            margin-top: 10px;
            font-size: 15px;
            line-height: 1.6;
        }

        .info strong {
            color: #0ff;
        }

        .deskripsi {
            margin-top: 25px;
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 10px;
            line-height: 1.8;
            color: #ddd;
            box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.05);
        }

        a.back-btn {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: linear-gradient(90deg, #00c2ff, #0078ff);
            color: #000;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        a.back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 10px #00c2ff;
        }
    </style>
</head>
<body>
    <div class="detail-container">
        <?php if (!empty($produk['gambar'])): ?>
            <img src="../uploads/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
        <?php else: ?>
            <img src="../assets/img/no-image.png" alt="Tidak ada gambar">
        <?php endif; ?>

        <h2><?= htmlspecialchars($produk['nama_produk']) ?></h2>

        <div class="info">
            <p><strong>Kategori:</strong> <?= htmlspecialchars($produk['kategori']) ?></p>
            <p><strong>Harga:</strong> Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
            <p><strong>Stok:</strong> <?= htmlspecialchars($produk['stok']) ?></p>
        </div>

        <div class="deskripsi">
            <h4>📝 Deskripsi Produk</h4>
            <p><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>
        </div>

        <a href="produk-list.php" class="back-btn">← Kembali ke Daftar Produk</a>
    </div>
</body>
</html>
