<?php 
include "config.php"; 
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM komputer_toko WHERE id='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Data Barang</h2>

<form method="POST">
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" value="<?= $data['nama_barang']; ?>" required>

    <label>Jenis Barang</label>
    <input type="text" name="jenis_barang" value="<?= $data['jenis_barang']; ?>" required>

    <label>Harga Barang</label>
    <input type="number" name="harga_barang" value="<?= $data['harga_barang']; ?>" required>

    <label>Stock Barang</label>
    <input type="number" name="stock_barang" value="<?= $data['stock_barang']; ?>" required>

    <button type="submit" name="update" class="btn">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    $nama = $_POST['nama_barang'];
    $jenis = $_POST['jenis_barang'];
    $harga = $_POST['harga_barang'];
    $stock = $_POST['stock_barang'];

    $query = mysqli_query($koneksi, "UPDATE komputer_toko SET 
        nama_barang='$nama', 
        jenis_barang='$jenis', 
        harga_barang='$harga', 
        stock_barang='$stock' 
        WHERE id='$id'");

    if($query){
        echo "<script>alert('Data berhasil diperbarui'); window.location='index.php';</script>";
    }
}
?>

</body>
</html>
