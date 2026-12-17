<?php
require_once "config/koneksi.php";

/* =============================
   CEK REQUEST
============================= */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

/* =============================
   AMBIL & VALIDASI DATA
============================= */
$paket_id = isset($_POST['paket_id']) ? (int)$_POST['paket_id'] : 0;
$nama     = trim($_POST['nama'] ?? '');
$email    = trim($_POST['email'] ?? '');
$metode   = trim($_POST['metode'] ?? '');
$total    = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;

if ($paket_id <= 0 || $nama === '' || $email === '' || $metode === '' || $total <= 0) {
    die("Data tidak lengkap. Silakan kembali dan isi form dengan benar.");
}

/* =============================
   SIMPAN KE DATABASE
============================= */
$status = "MENUNGGU PEMBAYARAN";

$query = "INSERT INTO pemesanan 
          (paket_id, nama, email, metode, total, status)
          VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param(
    $stmt,
    "isssis",
    $paket_id,
    $nama,
    $email,
    $metode,
    $total,
    $status
);

mysqli_stmt_execute($stmt);

/* =============================
   CEK HASIL INSERT
============================= */
if (mysqli_stmt_affected_rows($stmt) <= 0) {
    die("Gagal menyimpan data pembayaran.");
}

mysqli_stmt_close($stmt);

/* =============================
   REDIRECT KE HALAMAN SUKSES
============================= */
header("Location: sukses.php");
exit;
