<?php
include 'koneksi.php';
mysqli_query($koneksi, "UPDATE servis SET kode='".$_POST['kode']."', id_pelanggan='".$_POST['id_pelanggan']."', merk='".$_POST['merk']."', keluhan='".$_POST['keluhan']."' WHERE id_servis='".$_POST['id_servis']."'");
header("location:index.php");
?>