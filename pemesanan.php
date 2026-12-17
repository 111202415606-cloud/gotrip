<?php
session_start();
require_once "../config/koneksi.php";

$data = mysqli_query($conn, "
  SELECT pemesanan.*, paket.nama AS nama_paket
  FROM pemesanan
  JOIN paket ON pemesanan.paket_id = paket.id
  ORDER BY pemesanan.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pemesanan | Admin GoTrip</title>

<style>
:root{
  --primary:#0ea5a3;
  --bg:#f4f7fb;
  --card:#ffffff;
  --text:#0f172a;
  --muted:#6b7280;
}

body{
  font-family:Inter,Arial,sans-serif;
  background:var(--bg);
  margin:0;
  color:var(--text);
}

/* HEADER */
header{
  background:var(--card);
  padding:18px 30px;
  box-shadow:0 4px 20px rgba(2,6,23,.05);
}
nav{
  display:flex;
  gap:20px;
  align-items:center;
}
nav a{
  text-decoration:none;
  color:var(--text);
  font-weight:600;
}
nav a:hover{
  color:var(--primary);
}

/* CONTAINER */
.container{
  max-width:1100px;
  margin:40px auto;
  padding:30px;
}

/* TITLE */
h2{
  margin:0 0 20px;
}

/* TABLE CARD */
.table-card{
  background:var(--card);
  border-radius:18px;
  box-shadow:0 20px 50px rgba(2,6,23,.08);
  overflow:hidden;
}

table{
  width:100%;
  border-collapse:collapse;
}

th,td{
  padding:14px 16px;
  border-bottom:1px solid #e5e7eb;
}

th{
  background:#f8fafc;
  font-size:14px;
  color:#334155;
  text-align:left;
}

tr:hover td{
  background:#f9fafb;
}

/* STATUS BADGE */
.badge{
  padding:6px 12px;
  border-radius:999px;
  font-size:12px;
  font-weight:700;
}

.waiting{
  background:#fff7ed;
  color:#f97316;
}

.done{
  background:#ecfdf5;
  color:#16a34a;
}

/* BUTTON */
.btn{
  padding:7px 14px;
  background:var(--primary);
  color:#fff;
  border-radius:999px;
  text-decoration:none;
  font-size:13px;
  font-weight:600;
  transition:.2s;
}
.btn:hover{
  background:#0891b2;
  transform:translateY(-1px);
}
</style>
</head>

<body>

<!-- HEADER -->
<header>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="paket.php">Paket</a>
    <a href="../logout.php">Logout</a>
  </nav>
</header>

<!-- CONTENT -->
<div class="container">

  <h2>🧾 Data Pemesanan</h2>

  <div class="table-card">
    <table>
      <tr>
        <th>No</th>
        <th>Paket</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Metode</th>
        <th>Total</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>

      <?php $no=1; while($p = mysqli_fetch_assoc($data)): ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $p['nama_paket']; ?></td>
        <td><?= $p['nama']; ?></td>
        <td><?= $p['email']; ?></td>
        <td><?= $p['metode']; ?></td>
        <td><strong>Rp <?= number_format($p['total'],0,',','.'); ?></strong></td>
        <td>
          <?php if($p['status']=="MENUNGGU PEMBAYARAN"): ?>
            <span class="badge waiting"><?= $p['status']; ?></span>
          <?php else: ?>
            <span class="badge done"><?= $p['status']; ?></span>
          <?php endif; ?>
        </td>
        <td>
          <?php if($p['status']=="MENUNGGU PEMBAYARAN"): ?>
            <a href="konfirmasi.php?id=<?= $p['id']; ?>" class="btn">
              Konfirmasi
            </a>
          <?php else: ?>
            ✔
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

</div>

</body>
</html>
