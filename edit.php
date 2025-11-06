<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tb_pasien WHERE id_pasien='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
  $nama = $_POST['nama'];
  $umur = $_POST['umur'];
  $alamat = $_POST['alamat'];
  $keluhan = $_POST['keluhan'];

  mysqli_query($conn, "UPDATE tb_pasien SET nama='$nama', umur='$umur', alamat='$alamat', keluhan='$keluhan' WHERE id_pasien='$id'");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Pasien</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>Edit Data Pasien</h2>
  <form method="post">
    <div class="mb-3">
      <label>Nama</label>
      <input type="text" name="nama" value="<?= $row['nama']; ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Umur</label>
      <input type="number" name="umur" value="<?= $row['umur']; ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Alamat</label>
      <textarea name="alamat" class="form-control" required><?= $row['alamat']; ?></textarea>
    </div>
    <div class="mb-3">
      <label>Keluhan</label>
      <input type="text" name="keluhan" value="<?= $row['keluhan']; ?>" class="form-control" required>
    </div>
    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
