<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Toko Komputer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data Barang Komputer</h2>
<a href="tambah.php" class="btn">+ Tambah Barang</a>

<table border="1" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama Barang</th>
        <th>Jenis Barang</th>
        <th>Harga Barang</th>
        <th>Stock</th>
        <th>Aksi</th>
    </tr>

    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM komputer_toko");
    while($data = mysqli_fetch_array($query)){
    ?>
    <tr>
        <td><?= $data['id']; ?></td>
        <td><?= $data['nama_barang']; ?></td>
        <td><?= $data['jenis_barang']; ?></td>
        <td><?= $data['harga_barang']; ?></td>
        <td><?= $data['stock_barang']; ?></td>
        <td>
            <a href="edit.php?id=<?= $data['id']; ?>" class="btn-edit">Edit</a>
            <a href="hapus.php?id=<?= $data['id']; ?>" class="btn-delete"
               onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

<script src="script.js"></script>
</body>
</html>
