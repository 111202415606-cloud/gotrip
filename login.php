<?php
session_start();
include 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Login GoTrip</title>
  <link rel="stylesheet" href="css/gotrip.css">
</head>

<body class="auth">

<form method="post" class="card-auth">
  <h2>Login GoTrip</h2>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button class="btn" name="login">Login</button>
</form>

<?php
if (isset($_POST['login'])) {

  $email = $_POST['email'];
  $pass  = $_POST['password'];

  $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  $u = mysqli_fetch_assoc($q);

  if ($u && password_verify($pass, $u['password'])) {

    $_SESSION['user'] = $u;

    if ($u['role'] == 'admin') {
      header("Location: admin/dashboard.php");
    } else {
      header("Location: index.php");
    }
    exit;

  } else {
    echo "<script>alert('Login gagal');</script>";
  }
}
?>
</body>
</html>
