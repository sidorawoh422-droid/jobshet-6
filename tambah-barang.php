<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <h3>Form Tambah Barang</h3>
    </header>
    <form action="proses-tambah-barang.php" method="post">
        <fieldset>
            <p>
                <label for="kode">Kode Barang</label>
                <input type="text" name="kode" placeholder="kode barang" id="">
            </p>
            <p>
                <label for="kode">Nama Barang</label>
                <input type="text" name="nama" placeholder="nama barang" id="">
            </p>
            <p>
                <label for="kode">Merk Barang</label>
                <input type="text" name="merk" placeholder="merk barang" id="">
            </p>
            <p>
                <label for="kode">Harga Barang</label>
                <input type="number" name="harga" placeholder="harga barang" id="">
            </p>
            <p>
                <label for="kode">Jumlah Barang</label>
                <input type="number" name="jumlah" placeholder="jumalah barang" id="">
            </p>
            <p>
                <input type="submit" value="tambah" name="tambah">
            </p>
        </fieldset>
    </form>
</body>
</html>