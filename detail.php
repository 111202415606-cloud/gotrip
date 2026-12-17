<?php
require_once "config/koneksi.php";

/* ambil id dari URL */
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
<title><?= $p['nama']; ?> — GoTrip</title>

<style>
:root{
  --accent:#0ea5a3;
  --text:#0f172a;
  --muted:#64748b;
  --bg:#f8fafc;
}
*{box-sizing:border-box}
body{
  margin:0;
  font-family:Inter,system-ui,Segoe UI,Roboto,Arial;
  background:var(--bg);
  color:var(--text);
}
a{text-decoration:none;color:inherit}
.container{
  max-width:1000px;
  margin:auto;
  padding:20px;
}

/* HEADER */
header{
  background:#fff;
  box-shadow:0 4px 18px rgba(2,6,23,.08);
}
.header-inner{
  display:flex;
  align-items:center;
  gap:14px;
}
.logo{
  width:42px;height:42px;
  background:#fff;
  border-radius:12px;
  display:grid;
  place-items:center;
  box-shadow:0 6px 18px rgba(2,6,23,.1);
}

/* DETAIL */
.detail{
  display:grid;
  grid-template-columns:1.2fr .8fr;
  gap:30px;
  margin-top:30px;
}
.detail img{
  width:100%;
  height:360px;
  object-fit:cover;
  border-radius:20px;
  box-shadow:0 14px 40px rgba(2,6,23,.15);
}

.info h1{
  margin:0 0 10px;
  font-size:28px;
}
.meta{
  display:flex;
  justify-content:space-between;
  color:var(--muted);
  margin-bottom:14px;
}
.price{
  font-size:24px;
  font-weight:700;
  color:var(--accent);
}

/* FEATURES */
.features{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  margin:16px 0;
}
.features span{
  background:#f1f5f9;
  padding:8px 14px;
  border-radius:999px;
  font-size:13px;
  font-weight:600;
}

/* DESC */
.desc{
  line-height:1.7;
  color:#475569;
  margin-top:10px;
}

/* BUTTON */
.btn{
  display:inline-block;
  margin-top:20px;
  background:var(--accent);
  color:#fff;
  padding:12px 26px;
  border-radius:999px;
  font-weight:600;
}

/* RESPONSIVE */
@media(max-width:900px){
  .detail{
    grid-template-columns:1fr;
  }
  .detail img{
    height:260px;
  }
}
</style>
</head>

<body>

<header>
  <div class="container header-inner">
    <div class="logo">✈️</div>
    <strong>GoTrip</strong>
    <a href="index.php" style="margin-left:auto;color:#0284c7">← Kembali</a>
  </div>
</header>

<section class="container detail">

  <!-- IMAGE -->
  <img src="admin/gambar/<?= $p['gambar']; ?>" alt="<?= $p['nama']; ?>">

  <!-- INFO -->
  <div class="info">
    <h1><?= $p['nama']; ?></h1>

    <div class="meta">
      <span><?= $p['wilayah']; ?></span>
      <span class="price">Rp <?= number_format($p['harga'],0,',','.'); ?></span>
    </div>

    <div class="features">
      <span>Hotel Bintang 3</span>
      <span>Sarapan</span>
      <span>Guide Indonesia</span>
      <span>Transport</span>
    </div>

    <div class="desc">
      <?= nl2br($p['deskripsi']); ?>
    </div>

<a href="pembayaran.php?id=<?= $p['id']; ?>" class="btn">
  Pesan Sekarang
</a>
  </div>

</section>

</body>
</html>
