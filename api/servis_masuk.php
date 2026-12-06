<?php
include '../koneksi.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$data = mysqli_query($koneksi, "SELECT * FROM service_masuk");
$hasil = [];
while($d = mysqli_fetch_assoc($data)){
    $hasil[] = $d;
}
echo json_encode(["status" => "sukses", "data" => $hasil]);
?>