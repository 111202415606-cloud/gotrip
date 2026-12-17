<?php
session_start();

// CEK ADMIN
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: /gotrip/login.php");
    exit;
}

include "../config/koneksi.php";

if (isset($_POST['simpan'])) {

    $nama       = $_POST['nama'];
    $wilayah    = $_POST['wilayah'];
    $harga      = $_POST['harga'];
    $durasi     = $_POST['durasi'];
    $deskripsi  = $_POST['deskripsi'];

    // UPLOAD GAMBAR
    $file = $_FILES['gambar']['name'];
    $tmp  = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "gambar/" . $file);

    mysqli_query($conn, "INSERT INTO paket 
        (nama, wilayah, harga, durasi, gambar, deskripsi)
        VALUES (
            '$nama',
            '$wilayah',
            '$harga',
            '$durasi',
            '$file',
            '$deskripsi'
        )
    ");

    echo "<script>
        alert('Paket berhasil ditambahkan');
        window.location='paket.php';
    </script>";
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Paket</title>

<style>
body{
  font-family:Inter, Arial, sans-serif;
  background:#f4f7fb;
  margin:0;
}

.header{
  background:#ffffff;
  padding:18px 30px;
  box-shadow:0 4px 20px rgba(0,0,0,.05);
}
.header a{
  text-decoration:none;
  color:#0ea5a3;
  font-weight:600;
}

.container{
  max-width:700px;
  margin:40px auto;
  background:#ffffff;
  padding:30px;
  border-radius:20px;
  box-shadow:0 20px 50px rgba(2,6,23,.08);
}

h2{
  margin-top:0;
  margin-bottom:25px;
}

label{
  font-weight:600;
  display:block;
  margin-bottom:6px;
}

input, textarea{
  width:95%;
  padding:12px;
  border-radius:10px;
  border:1px solid #e5e7eb;
  margin-bottom:18px;
  font-size:14px;
}

textarea{resize:vertical}

button{
  padding:14px 30px;
  background:#0ea5a3;
  color:#fff;
  border:none;
  border-radius:999px;
  font-size:15px;
  cursor:pointer;
}

button:hover{
  background:#0891b2;
}
</style>
</head>

<body>

<div class="header">
  <a href="paket.php">⬅ Kembali ke Data Paket</a>
</div>

<div class="container">
  <h2>➕ Tambah Paket Wisata</h2>

  <form method="POST" enctype="multipart/form-data">

    <label>Nama Paket</label>
    <input type="text" name="nama" required>

    <label>Wilayah</label>
    <input type="text" name="wilayah" required>

    <label>Harga</label>
    <input type="number" name="harga" required>

    <label>Durasi</label>
    <input type="text" name="durasi" placeholder="Contoh: 4 Hari 3 Malam" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4" required></textarea>

    <label>Gambar</label>
    <input type="file" name="gambar" required>

    <button type="submit" name="simpan">💾 Simpan Paket</button>

  </form>
</div>

</body>
</html>
