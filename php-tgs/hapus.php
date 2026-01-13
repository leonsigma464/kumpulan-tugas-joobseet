<?php
include "config.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM komputer_toko WHERE id='$id'");

if($query){
    echo "<script>alert('Data berhasil dihapus'); window.location='index.php';</script>";
}
?>
