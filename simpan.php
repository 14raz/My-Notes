<?php
include "../database/koneksi.php";

$judul = $_POST['judul'];
$isi = $_POST['isi'];
$tanggal = $_POST['tanggal'];
$kategori = $_POST['kategori'];

$query = mysqli_query($conn, "INSERT INTO quotes (judul, isi, tanggal, kategori)
VALUES ('$judul', '$isi', '$tanggal', '$kategori')");

if($query){
    header("Location: ../index.php");
}else{
    echo "Data gagal disimpan!";
}
?>