<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Data Barang</h2>

<form method="POST">
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" required>

    <label>Jenis Barang</label>
    <input type="text" name="jenis_barang" required>

    <label>Harga Barang</label>
    <input type="number" name="harga_barang" required>

    <label>Stock Barang</label>
    <input type="number" name="stock_barang" required>

    <button type="submit" name="simpan" class="btn">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
    $nama = $_POST['nama_barang'];
    $jenis = $_POST['jenis_barang'];
    $harga = $_POST['harga_barang'];
    $stock = $_POST['stock_barang'];

    $query = mysqli_query($koneksi, 
    "INSERT INTO komputer_toko (nama_barang, jenis_barang, harga_barang, stock_barang) 
     VALUES ('$nama', '$jenis', '$harga', '$stock')");


    if($query){
        echo "<script>alert('Berhasil disimpan'); window.location='index.php';</script>";
    }
}
?>

</body>
</html>
