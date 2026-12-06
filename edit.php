<?php include 'koneksi.php'; $d=mysqli_fetch_array(mysqli_query($koneksi,"SELECT * FROM servis WHERE id_servis='".$_GET['id']."'")); ?>
<html><head><title>Edit</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container mt-4"><h3>Edit Servis</h3>
<form action="update.php" method="POST">
<input type="hidden" name="id_servis" value="<?= $d['id_servis']; ?>">
Kode: <input type="text" name="kode" class="form-control mb-2" value="<?= $d['kode']; ?>">
Pelanggan: <select name="id_pelanggan" class="form-control mb-2">
<?php $p=mysqli_query($koneksi,"SELECT * FROM pelanggan"); while($r=mysqli_fetch_array($p)){ $s=($r['id_pelanggan']==$d['id_pelanggan'])?'selected':''; echo "<option value='".$r['id_pelanggan']."' $s>".$r['nama']."</option>"; } ?>
</select>
Merk: <input type="text" name="merk" class="form-control mb-2" value="<?= $d['merk']; ?>">
Keluhan: <textarea name="keluhan" class="form-control mb-2"><?= $d['keluhan']; ?></textarea>
<button class="btn btn-success">Update</button> <a href="index.php" class="btn btn-secondary">Kembali</a>
</form></div></body></html>