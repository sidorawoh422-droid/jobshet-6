<?php
include("../koneksi.php");

if(isset($_GET['kode'])){
    $kode = $_GET['kode'];
    $sql = "DELETE FROM barang WHERE kode=$kode";
    $query = mysqli_query($db, $sql);

    if($query){
        header('Location: data-barang.php');
    }else{
        die("Gagal menghapus...");
    }
}else {
    die("Akses dilarang");
}
?>