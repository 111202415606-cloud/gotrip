<?php
session_start();
include "../config/koneksi.php";

/* CEK ID */
if (!isset($_GET['id'])) {
    header("Location: paket.php");
    exit;
}

$id = intval($_GET['id']);

/* AMBIL DATA PAKET */
$query = mysqli_query($conn, "SELECT * FROM paket WHERE id=$id");
$data  = mysqli_fetch_assoc($query);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Paket</title>

<style>
body{
  font-family:Inter,Arial,sans-serif;
  background:#f4f7fb;
  margin:0;
}
.container{
  max-width:700px;
  margin:40px auto;
  background:#fff;
  padding:30px;
  border-radius:20px;
  box-shadow:0 20px 50px rgba(2,6,23,.08);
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
}
img{
  border-radius:12px;
  margin-bottom:10px;
}
button{
  padding:14px 30px;
  background:#0ea5a3;
  color:#fff;
  border:none;
  border-radius:999px;
  font-size:15px;
  cursor:pointer;
}
.back{
  display:inline-block;
  margin-bottom:20px;
  color:#0ea5a3;
  text-decoration:none;
  font-weight:600;
}
</style>
</head>

<body>

<div class="container">

<a href="paket.php" class="back">⬅ Kembali ke Data Paket</a>

<h2>✏ Edit Paket Wisata</h2>

<form method="POST" enctype="multipart/form-data">

  <label>Nama Paket</label>
  <input type="text" name="nama" value="<?= $data['nama']; ?>" required>

  <label>Wilayah</label>
  <input type="text" name="wilayah" value="<?= $data['wilayah']; ?>" required>

  <label>Harga</label>
  <input type="number" name="harga" value="<?= $data['harga']; ?>" required>

  <label>Durasi</label>
  <input type="text" name="durasi" value="<?= $data['durasi']; ?>" required>

  <label>Deskripsi</label>
  <textarea name="deskripsi" rows="4" required><?= $data['deskripsi']; ?></textarea>

  <label>Gambar Saat Ini</label><br>
  <img src="gambar/<?= $data['gambar']; ?>" width="140"><br>

  <label>Ganti Gambar (Opsional)</label>
  <input type="file" name="gambar">

  <button type="submit" name="update">💾 Update Paket</button>

</form>

</div>

</body>
</html>

<?php
/* PROSES UPDATE */
if (isset($_POST['update'])) {

    $nama       = $_POST['nama'];
    $wilayah    = $_POST['wilayah'];
    $harga      = $_POST['harga'];
    $durasi     = $_POST['durasi'];
    $deskripsi  = $_POST['deskripsi'];

    if (!empty($_FILES['gambar']['name'])) {
        $file = $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "gambar/".$file);
    } else {
        $file = $data['gambar'];
    }

    mysqli_query($conn, "UPDATE paket SET
        nama='$nama',
        wilayah='$wilayah',
        harga='$harga',
        durasi='$durasi',
        deskripsi='$deskripsi',
        gambar='$file'
        WHERE id=$id
    ");

    echo "<script>
      alert('Data paket berhasil diperbarui');
      window.location='paket.php';
    </script>";
}
?>
