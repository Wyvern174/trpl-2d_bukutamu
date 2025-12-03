<?php
//include, require

require 'koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$komentar = $_POST['komentar'];

$query = "INSERT INTO tamu (nama,email,komentar)
            VALUES('$nama', '$email', '$komentar')";

$sql = $koneksi->query($query);

if ($sql) {
    Header("Location: index.php");
} else {
    echo "Gagal menyimpan data";
}
?>


