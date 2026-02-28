<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

// Ambil ID dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: produk-list.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data produk berdasarkan ID
$stmt = $conn->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produk) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='produk-list.php';</script>";
    exit;
}

// Proses update data
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_produk = trim($_POST['nama_produk']);
    $kategori = trim($_POST['kategori']);
    $harga = trim($_POST['harga']);
    $stok = trim($_POST['stok']);

    if ($nama_produk && $kategori && $harga && $stok) {
        $update = $conn->prepare("UPDATE produk SET nama_produk = ?, kategori = ?, harga = ?, stok = ? WHERE id = ?");
        $update->execute([$nama_produk, $kategori, $harga, $stok, $id]);
        $msg = "✅ Produk berhasil diperbarui!";
        // Refresh data
        $stmt->execute([$id]);
        $produk = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $msg = "⚠️ Semua kolom wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - TestingLSP1</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .container {
            width: 480px;
            background: rgba(20, 20, 20, 0.65);
            border: 1px solid rgba(0, 194, 255, 0.2);
            backdrop-filter: blur(14px);
            box-shadow: 0 0 25px rgba(0, 194, 255, 0.1);
            border-radius: 20px;
            padding: 35px;
            animation: fadeIn 0.8s ease;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #00c2ff;
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏️ Edit Produk</h2>
        <?php if ($msg): ?>
            <p class="msg"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>

            <label>Kategori</label>
            <input type="text" name="kategori" value="<?= htmlspecialchars($produk['kategori']) ?>" required>

            <label>Harga</label>
            <input type="number" name="harga" value="<?= htmlspecialchars($produk['harga']) ?>" required>

            <label>Stok</label>
            <input type="number" name="stok" value="<?= htmlspecialchars($produk['stok']) ?>" required>

            <button type="submit">💾 Simpan Perubahan</button>
        </form>

        <a href="produk-list.php" class="back-link">⬅️ Kembali ke Daftar Produk</a>
    </div>
</body>
</html>
