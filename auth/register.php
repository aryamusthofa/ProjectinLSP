<?php
session_start();
require_once "../config/database.php";

$db = new Database();
$conn = $db->connect();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // cek username sudah ada atau belum
        $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->rowCount() > 0) {
            $message = "❌ Username sudah digunakan!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
            $stmt->execute([$username, $hash]);
            $message = "✅ Registrasi berhasil! Silakan login.";
        }
    } else {
        $message = "⚠️ Username dan password tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - TestingLSP1</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
  <div class="login-box">
    <h2>📝 Daftar Akun Baru</h2>

    <?php if ($message): ?>
      <p style="color: lightgreen;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit" name="register">Daftar</button>
    </form>

    <p style="margin-top: 15px;">Sudah punya akun? <a href="login.php" style="color: #bb86fc;">Login</a></p>
  </div>
</body>
</html>

