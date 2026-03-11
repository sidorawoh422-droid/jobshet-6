<?php include("../koneksi.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
</head>
<body>
    <h1>Data barang</h1>
    <br>
    <a href="../index.php">Kembali</a>
    <br>
    <a href="tambah-barang.php">[+] Tambah barang</a>
    <table border="1">
        <thead>
            <tr>
                <th>Kode barang</th>
                <th>Nama barang</th>
                <th>Merk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM barang";
            $query = mysqli_query($db, $sql);

            while($databarang = mysqli_fetch_array($query)){
                echo "<tr>";

                echo "<td>".$databarang['kode']. "</td>";
                echo "<td>".$databarang['nama']. "</td>";
                echo "<td>".$databarang['merk']. "</td>";
                echo "<td>".$databarang['harga']. "</td>";
                echo "<td>".$databarang['jumlah']. "</td>";

                echo "<td>";
                echo "<a href='edit-barang.php?kode=".$databarang['kode']."'>Edit</a> | ";
                echo "<a href='hapus-barang.php?kode=".$databarang['kode']."'>Hapus</a> ";
                echo "</td>";

                echo "</tr>";
            }
            ?>
        </tbody>
    </tabel>
    <p>Total: <?php echo mysqli_num_rows($query)?></p>
</body>
</html>