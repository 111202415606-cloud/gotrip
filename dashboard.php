<?php
session_start();
require_once "../config/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin - GoTrip</title>

<style>
body{
  font-family:Inter,Arial;
  background:#f8fafc;
  margin:0;
}
.container{
  max-width:1100px;
  margin:auto;
  padding:30px;
}
h1{
  margin-bottom:6px;
}
small{color:#64748b}
.grid{
  margin-top:30px;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:20px;
}
.card{
  background:#fff;
  padding:30px;
  border-radius:18px;
  box-shadow:0 12px 30px rgba(2,6,23,.08);
  text-align:center;
}
.card h3{
  margin:10px 0;
}
.card p{
  font-size:14px;
  color:#64748b;
}
.btn{
  display:inline-block;
  margin-top:15px;
  background:#0ea5a3;
  color:#fff;
  padding:10px 22px;
  border-radius:999px;
  text-decoration:none;
}
.logout{
  background:#ef4444;
}
header{
  background:#fff;
  padding:20px 30px;
  box-shadow:0 4px 20px rgba(2,6,23,.05);
}
nav a{
  margin-right:15px;
  text-decoration:none;
  color:#0f172a;
  font-weight:600;
}

/* FLOATING VIEW WEBSITE BUTTON */
.floating-web{
  position:fixed;
  right:24px;
  bottom:24px;
  width:56px;
  height:56px;
  background:#0ea5a3;
  color:#fff;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:24px;
  text-decoration:none;
  box-shadow:0 10px 30px rgba(14,165,163,.4);
  transition:.25s ease;
  z-index:999;
}

.floating-web:hover{
  transform:translateY(-4px) scale(1.05);
  background:#0891b2;
}

</style>
</head>

<body>

<header>
  <nav>

    <a href="../logout.php">Logout</a>
  </nav>
</header>

<div class="container">
  <h1>Dashboard Admin</h1>
  <small>Kelola paket & konfirmasi pemesanan GoTrip</small>

  <div class="grid">

    <!-- PAKET -->
    <div class="card">
      <h3>📦 Kelola Paket</h3>
      <p>Lihat, tambah, edit, dan hapus paket wisata</p>
      <a href="paket.php" class="btn">Buka Paket</a>
    </div>



    <!-- PEMESANAN -->
    <div class="card">
      <h3>🧾 Pemesanan</h3>
      <p>Cek & konfirmasi pembayaran user</p>
      <a href="pemesanan.php" class="btn">Lihat Pesanan</a>
    </div>

  </div>
</div>

<a href="../index.php" target="_blank" class="floating-web">
  🌍
</a>

</body>
</html>
