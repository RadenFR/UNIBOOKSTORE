<?php
if (isset($_POST['ID_Penerbit'])) {
    include "koneksi.php";
    $ID_Penerbit = $_POST['ID_Penerbit'];
    $Nama = $_POST['Nama'];
    $Alamat = $_POST['Alamat'];
    $Kota = $_POST['Kota'];
    $Telepon = $_POST['Telepon'];
    $query1 =  "INSERT INTO tpenerbit (ID_Penerbit, Nama, Alamat, Kota, Telepon)  VALUES(
    '$ID_Penerbit',
    '$Nama',
    '$Alamat',
    '$Kota',
    '$Telepon')";
    $cek1 = mysqli_query($mysqli, $query1);
    if ($cek1 == 1) {
        header('Location:admin.php');
    } else {
        header('Location:admin.php');
    }
}
