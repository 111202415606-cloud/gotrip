<?php
require_once "config/koneksi.php";

/* ambil pesanan terakhir */
$q = mysqli_query($conn, "SELECT * FROM pemesanan ORDER BY id DESC LIMIT 1");
$p = mysqli_fetch_assoc($q);

if (!$p) {
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pesanan Berhasil</title>

<style>
body{
  font-family:Inter,Arial;
  background:#f8fafc;
  display:grid;
  place-items:center;
  height:100vh;
}
.card{
  background:#fff;
  padding:40px;
  border-radius:20px;
  text-align:center;
  box-shadow:0 14px 40px rgba(2,6,23,.1);
  max-width:420px;
}
.status{
  color:#f97316;
  font-weight:700;
}
.btn{
  display:inline-block;
  margin-top:20px;
  background:#0ea5a3;
  color:#fff;
  padding:12px 26px;
  border-radius:999px;
  text-decoration:none;
}
small{color:#64748b}
</style>
</head>

<body>

<div class="card">
  <h1>✅ Pesanan Berhasil</h1>

  <p>
    Terima kasih <strong><?= $p['nama']; ?></strong><br>
    Pesanan Anda telah dibuat.
  </p>

  <p>
    Status Pembayaran:<br>
    <span class="status"><?= $p['status']; ?></span>
  </p>

  <p>
    Silakan lakukan pembayaran melalui metode:<br>
    <strong><?= $p['metode']; ?></strong>
  </p>

  <small>
    Admin akan mengonfirmasi pembayaran Anda.
  </small>

  <br>
  <a href="index.php" class="btn">Kembali ke Beranda</a>
</div>

</body>
</html>
