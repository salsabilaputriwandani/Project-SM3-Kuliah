<?php include 'koneksi.php'; ?>
<html><head><title>Tambah</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body><div class="container mt-4">
<h3>Tambah Servis</h3>
<form action="proses.php" method="POST">
Kode: <input type="text" name="kode" class="form-control mb-2" required>
Pelanggan: <select name="id_pelanggan" class="form-control mb-2">
<?php $p=mysqli_query($koneksi,"SELECT * FROM pelanggan"); while($r=mysqli_fetch_array($p)){ echo "<option value='".$r['id_pelanggan']."'>".$r['nama']."</option>"; } ?>
</select>
Merk: <input type="text" name="merk" class="form-control mb-2" required>
Keluhan: <textarea name="keluhan" class="form-control mb-2" required></textarea>
<button class="btn btn-success">Simpan</button> <a href="index.php" class="btn btn-secondary">Kembali</a>
</form></div></body></html>