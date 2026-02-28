<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

// Pastikan parameter id ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID produk tidak valid!'); window.location='produk-list.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// Cek apakah produk ada
$cek = $conn->prepare("SELECT * FROM produk WHERE id = ?");
$cek->execute([$id]);
$produk = $cek->fetch(PDO::FETCH_ASSOC);

if (!$produk) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='produk-list.php';</script>";
    exit;
}

// Jika user menekan konfirmasi hapus
if (isset($_POST['hapus'])) {
    $hapus = $conn->prepare("DELETE FROM produk WHERE id = ?");
    $hapus->execute([$id]);
    echo "<script>alert('✅ Produk berhasil dihapus!'); window.location='produk-list.php';</script>";
    exit;
}

// Jika user menekan batal
if (isset($_POST['batal'])) {
    header("Location: produk-list.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Produk - TestingLSP1</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .container {
            width: 420px;
            background: rgba(15, 15, 15, 0.8);
            border: 1px solid rgba(255, 0, 0, 0.3);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 0 25px rgba(255, 0, 0, 0.15);
            text-align: center;
            animation: fadeIn 0.8s ease;
        }
        h2 {
            color: #ff4d4d;
            text-shadow: 0 0 6px #ff0000;
        }
        .msg {
            color: #f5f5f5;
            margin-bottom: 20px;
        }
        button {
            width: 45%;
            margin: 10px;
            padding: 10px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .hapus-btn {
            background: linear-gradient(90deg, #ff4d4d, #ff0000);
            color: #000;
        }
        .hapus-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 10px #ff4d4d;
        }
        .batal-btn {
            background: linear-gradient(90deg, #00c2ff, #0078ff);
            color: #000;
        }
        .batal-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 10px #00c2ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🗑️ Hapus Produk</h2>
        <p class="msg">
            Apakah kamu yakin ingin menghapus produk:<br>
            <strong>"<?= htmlspecialchars($produk['nama_produk']) ?>"</strong> ?
        </p>
        <form method="POST">
            <button type="submit" name="hapus" class="hapus-btn">Ya, Hapus</button>
            <button type="submit" name="batal" class="batal-btn">Batal</button>
        </form>
    </div>
</body>
</html>
