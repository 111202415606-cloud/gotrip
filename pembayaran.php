<?php
require_once "config/koneksi.php";

if (!isset($_GET['id'])) {
  header("Location: index.php");
  exit;
}

$id = (int)$_GET['id'];
$q  = mysqli_query($conn, "SELECT * FROM paket WHERE id=$id");
$p  = mysqli_fetch_assoc($q);

if (!$p) {
  echo "Paket tidak ditemukan";
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran — <?= $p['nama']; ?></title>

<style>
body{
  margin:0;
  font-family:Inter,system-ui,Segoe UI,Roboto,Arial;
  background:#f8fafc;
}
.container{
  max-width:900px;
  margin:auto;
  padding:20px;
}
.card{
  background:#fff;
  border-radius:20px;
  box-shadow:0 14px 40px rgba(2,6,23,.1);
  padding:24px;
}
h1{margin-top:0}
.meta{
  display:flex;
  justify-content:space-between;
  color:#64748b;
}
.price{
  font-size:26px;
  font-weight:700;
  color:#0ea5a3;
}
.form{
  margin-top:20px;
  display:grid;
  gap:14px;
}
.form input,.form select{
  padding:12px;
  border-radius:12px;
  border:1px solid #e5e7eb;
}
.btn{
  background:#0ea5a3;
  color:#fff;
  padding:14px;
  border:none;
  border-radius:999px;
  font-size:16px;
  font-weight:600;
  cursor:pointer;
}
small{color:#64748b}
</style>
</head>

<body>

<div class="container">
  <div class="card">

    <h1>Pembayaran</h1>

    <p><strong><?= $p['nama']; ?></strong></p>

    <div class="meta">
      <span><?= $p['wilayah']; ?></span>
      <span class="price">
        Rp <?= number_format($p['harga'],0,',','.'); ?>
      </span>
    </div>

    <hr>

    <!-- FORM PEMBAYARAN -->
    <form class="form" method="post" action="proses_pembayaran.php">

      <!-- kirim ID paket -->
      <input type="hidden" name="paket_id" value="<?= $p['id']; ?>">
      <input type="hidden" name="harga" value="<?= $p['harga']; ?>">

      <label>
        Nama Lengkap
        <input type="text" name="nama" required>
      </label>

      <label>
        Email
        <input type="email" name="email" required>
      </label>

      <label>
        Metode Pembayaran
        <select name="metode" required>
          <option value="">-- Pilih Metode --</option>
          <option>Transfer Bank</option>
          <option>OVO</option>
          <option>DANA</option>
          <option>GOPAY</option>
        </select>
      </label>

      <button class="btn">Bayar Sekarang</button>

      <small>
        * Ini simulasi pembayaran (project kuliah)
      </small>
    </form>

  </div>
</div>

</body>
</html>
