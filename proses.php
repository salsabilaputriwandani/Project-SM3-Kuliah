<?php
include 'koneksi.php';
mysqli_query($koneksi, "INSERT INTO servis (kode, id_pelanggan, merk, keluhan) VALUES ('".$_POST['kode']."','".$_POST['id_pelanggan']."','".$_POST['merk']."','".$_POST['keluhan']."')");
header("location:index.php");
?>