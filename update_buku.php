<?php
if (isset($_POST['ID_Buku'])) {
    include "koneksi.php";
    $ID_Buku = $_POST['ID_Buku'];
    $Kategori = $_POST['Kategori'];
    $Nama_Buku = $_POST['Nama_Buku'];
    $Harga = $_POST['Harga'];
    $Stok = $_POST['Stok'];
    $Penerbit = $_POST['Penerbit'];
    $query1 =  "UPDATE tbuku SET Nama_Buku = '$Nama_Buku', Harga = '$Harga',Kategori = '$Kategori',Stok = '$Stok',Penerbit = '$Penerbit' WHERE ID_Buku='$ID_Buku'";
    echo $query1;
    $cek1 = mysqli_query($mysqli, $query1);
    if ($cek1 == 1) {
        header('location:admin.php');
    } else {
        echo 'Gagal';
    }
}

?>