<?php
$nama = $_POST['nama'];
$email = $_POST['email'];
$buku = $_POST['buku'];
$hari = $_POST['hari'];

$data = "$nama | $email | $buku | $hari hari\n";

file_put_contents("pesanan.txt", $data, FILE_APPEND);

header("Location:index.php");
?>