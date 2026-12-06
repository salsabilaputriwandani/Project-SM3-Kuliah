<?php
include 'koneksi.php';
mysqli_query($koneksi, "DELETE FROM servis WHERE id_servis='".$_GET['id']."'");
header("location:index.php");
?>