<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = md5($_POST['password']);

  $result = mysqli_query($conn, "SELECT * FROM tb_admin WHERE username='$username' AND password='$password'");
  if (mysqli_num_rows($result) > 0) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $username;
    header("Location: index.php");
  } else {
    echo "<script>alert('Username atau password salah!');</script>";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login Puskesmas</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">
<div class="card p-4 shadow" style="width:350px;">
  <h3 class="text-center">Login Admin</h3>
  <form method="post">
    <div class="mb-3">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" name="login" class="btn btn-success w-100">Login</button>
  </form>
</div>
</body>
</html>
