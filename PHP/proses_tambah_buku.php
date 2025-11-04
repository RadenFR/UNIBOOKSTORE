<?php
if (isset($_POST['ID_Buku'])) {
    include "koneksi.php";
    $ID_Buku = $_POST['ID_Buku'];
    $Kategori = $_POST['Kategori'];
    $Nama_Buku = $_POST['Nama_Buku'];
    $Harga = $_POST['Harga'];
    $Stok = $_POST['Stok'];
    $Penerbit = $_POST['Penerbit'];
    $query1 =  "INSERT INTO tbuku (ID_Buku, Kategori, Nama_Buku, Harga, Stok, Penerbit)  VALUES(
        '$ID_Buku',
        '$Kategori',
        '$Nama_Buku',
        '$Harga',
        '$Stok',
        '$Penerbit')";
    $cek1 = mysqli_query($mysqli, $query1);
    if ($cek1 == 1) {
        header('location:admin.php');
    } else {
        echo 'Gagal';
    }
}
?>