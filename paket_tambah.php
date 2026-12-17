<?php
include 'auth/cek_admin.php';
include 'config/koneksi.php';

if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO paket VALUES(
        NULL,
        '$_POST[nama]',
        '$_POST[harga]',
        '$_POST[deskripsi]'
    )");
    header("Location: dashboard_admin.php");
}
?>
<form method="post">
<input name="nama" placeholder="Nama Paket" required>
<input name="harga" type="number" placeholder="Harga" required>
<textarea name="deskripsi"></textarea>
<button name="simpan">Simpan</button>
</form>
