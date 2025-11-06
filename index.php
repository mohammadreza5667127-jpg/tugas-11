<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Pasien</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>Data Pasien Puskesmas</h2>
  <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Pasien</a>
  <a href="logout.php" class="btn btn-danger mb-3 float-end">Logout</a>
  <table class="table table-bordered table-striped">
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Umur</th>
      <th>Alamat</th>
      <th>Keluhan</th>
      <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    $data = mysqli_query($conn, "SELECT * FROM tb_pasien");
    while ($row = mysqli_fetch_assoc($data)) {
    ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= $row['nama']; ?></td>
      <td><?= $row['umur']; ?></td>
      <td><?= $row['alamat']; ?></td>
      <td><?= $row['keluhan']; ?></td>
      <td>
        <a href="edit.php?id=<?= $row['id_pasien']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus.php?id=<?= $row['id_pasien']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?');">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</div>
</body>
</html>
