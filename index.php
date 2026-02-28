<?php
/*require_once 'config/database.php';

$db = new Database();
$conn = $db->connect();

if ($conn) {
    echo "<h3 style='color:green'>Koneksi ke database testinglsp1 BERHASIL!</h3>";
} else {
    echo "<h3 style='color:red'>Koneksi GAGAL.</h3>";
}
header("Refresh:2; url=auth/login.php");*/

header("Location: auth/login.php");
exit;

?>
