<?php include 'config/koneksi.php'; ?>
<form method="post" class="card-auth">
<h2>Daftar Akun</h2>
<input type="text" name="nama" placeholder="Nama" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button class="btn" name="daftar">Daftar</button>
</form>


<?php
if(isset($_POST['daftar'])){
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
mysqli_query($conn,"INSERT INTO users VALUES(NULL,'$_POST[nama]','$_POST[email]','$pass','user')");
echo "<script>alert('Registrasi berhasil');location='login.php'</script>";
}
?>