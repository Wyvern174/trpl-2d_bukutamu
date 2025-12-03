<?php
include 'koneksi.php';

$id = $_GET['id']; // langsung ambil id

$Delete = mysqli_query($koneksi, "DELETE FROM tamu WHERE id = '$id'");

if ($Delete) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data";
}
?>

