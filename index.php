<?php include 'koneksi.php'; ?>
<html><head><title>Servis Laptop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body><div class="container mt-4">
<h3>Data Servis Laptop</h3>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Servis</a>
<table class="table table-bordered"><tr><th>Kode</th><th>Pelanggan</th><th>Merk</th><th>Keluhan</th><th>Aksi</th></tr>
<?php
$data = mysqli_query($koneksi, "SELECT servis.*, pelanggan.nama FROM servis JOIN pelanggan ON servis.id_pelanggan = pelanggan.id_pelanggan");
while($d = mysqli_fetch_array($data)){
echo "<tr><td>".$d['kode']."</td><td>".$d['nama']."</td><td>".$d['merk']."</td><td>".$d['keluhan']."</td>
<td><a href='edit.php?id=".$d['id_servis']."' class='btn btn-warning btn-sm'>Edit</a>
<a href='hapus.php?id=".$d['id_servis']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin hapus?')\">Hapus</a></td></tr>";
} ?>
</table></div></body></html>