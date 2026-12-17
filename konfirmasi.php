<?php
require_once "../config/koneksi.php";

$id = (int)$_GET['id'];

mysqli_query(
  $conn,
  "UPDATE pemesanan SET status='DIBAYAR' WHERE id=$id"
);

header("Location: pemesanan.php");
exit;
