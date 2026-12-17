<?php
include '../auth/cek_admin.php';
include '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM paket ORDER BY id DESC");
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Paket</title>

<style>
body{
  font-family:Inter, Arial, sans-serif;
  background:#f4f7fb;
  margin:0;
}

/* HEADER */
.header{
  background:#ffffff;
  padding:18px 30px;
  box-shadow:0 4px 20px rgba(0,0,0,.05);
}
.header a{
  text-decoration:none;
  font-weight:600;
  color:#0ea5a3;
}

/* CONTAINER */
.container{
  max-width:1100px;
  margin:40px auto;
  padding:30px;
  background:#ffffff;
  border-radius:18px;
  box-shadow:0 20px 50px rgba(2,6,23,.08);
}

h2{
  margin-top:0;
  margin-bottom:20px;
}

/* TABLE */
table{
  width:100%;
  border-collapse:collapse;
}
th, td{
  padding:14px;
  border-bottom:1px solid #e5e7eb;
}
th{
  background:#f1f5f9;
  text-align:left;
}

/* BUTTONS */
.btn{
  padding:8px 14px;
  background:#0ea5a3;
  color:#fff;
  text-decoration:none;
  border-radius:8px;
  font-size:13px;
}
.btn.edit{background:#0ea5a3}
.btn.danger{background:#ef4444}

/* BIG ADD BUTTON */
.add-box{
  margin-top:40px;
  padding:30px;
  background:#f0fdfa;
  border-radius:16px;
  text-align:center;
}
.add-box h3{
  margin:0 0 10px;
}
.add-btn{
  display:inline-block;
  margin-top:15px;
  padding:14px 34px;
  background:#0ea5a3;
  color:#fff;
  font-size:16px;
  border-radius:999px;
  text-decoration:none;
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

<!-- HEADER -->
<div class="header">
  <a href="dashboard.php">⬅ Kembali ke Dashboard</a>
  
</div>

<!-- CONTENT -->
<div class="container">

  <h2>📦 Data Paket Tour</h2>

  <table>
    <tr>
      <th>No</th>
      <th>Nama Paket</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>

    <?php $no=1; while($p=mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $p['nama'] ?></td>
      <td>Rp <?= number_format($p['harga'],0,',','.') ?></td>
      <td>
        <a href="edit_paket.php?id=<?= $p['id'] ?>" class="btn edit">✏ Edit</a>
        <a href="hapus_paket.php?id=<?= $p['id'] ?>"
           class="btn danger"
           onclick="return confirm('Yakin hapus paket ini?')">
           🗑 Hapus
        </a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>

  <!-- BIG ADD BUTTON -->
  <div class="add-box">
    <h3>➕ Tambah Paket Wisata Baru</h3>
    <p>Tambahkan paket tour baru untuk ditampilkan ke pengguna</p>
    <a href="tambah_paket.php" class="add-btn">Tambah Paket</a>
  </div>

</div>

<a href="../index.php" target="_blank" class="floating-web">
  🌍
</a>

</body>
</html>
