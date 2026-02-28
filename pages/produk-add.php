<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama_produk']);
    $kategori = trim($_POST['kategori']);
    $harga = trim($_POST['harga']);
    $stok = trim($_POST['stok']);
    $deskripsi = trim($_POST['deskripsi']);

    if ($nama && $harga && $stok) {
        $stmt = $conn->prepare("INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nama, $kategori, $harga, $stok, $deskripsi]);
        $message = "✅ Produk berhasil ditambahkan!";
    } else {
        $message = "⚠️ Nama, harga, dan stok tidak boleh kosong!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - TestingLSP1</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at center, #0a0a0a 0%, #000 100%);
            color: #f5f5f5;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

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

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 {
            text-align: center;
            color: #00c2ff;
            margin-bottom: 25px;
            text-shadow: 0 0 5px #00c2ff;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 10px;
            border: 1px solid rgba(0,194,255,0.2);
            background: rgba(255,255,255,0.05);
            color: #fff;
            outline: none;
            transition: all 0.2s ease;
        }

        input:focus, textarea:focus {
            border-color: #00c2ff;
            background: rgba(255,255,255,0.1);
        }

        button {
            width: 100%;
            background: linear-gradient(90deg, #00c2ff, #0078ff);
            border: none;
            color: #000;
            padding: 12px;
            margin-top: 20px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 10px #00c2ff;
        }

        .msg {
            text-align: center;
            margin-bottom: 10px;
            color: #00ffb3;
        }

        a {
            color: #00c2ff;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 10px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🛒 Tambah Produk</h2>

        <?php if ($message): ?>
            <p class="msg"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" required>

            <label>Kategori</label>
            <input type="text" name="kategori" placeholder="(opsional)">

            <label>Harga</label>
            <input type="number" name="harga" step="0.01" required>

            <label>Stok</label>
            <input type="number" name="stok" required>

            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3" placeholder="Keterangan singkat produk..."></textarea>

            <button type="submit">+ Tambah Produk</button>
            <a href="produk-list.php">⬅ Kembali ke Daftar Produk</a>
        </form>
    </div>
</body>
</html>
