<?php
$koneksi = mysqli_connect("localhost", "root", "", "servis_laptop");
if (!$koneksi) die("Koneksi gagal: " . mysqli_connect_error());
?>