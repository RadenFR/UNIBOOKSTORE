<?php
include 'Koneksi.php';
$ID_Penerbit = $_GET['ID_Penerbit'];
$query = "DELETE FROM tpenerbit where ID_Penerbit='$ID_Penerbit'";
$cek2 = mysqli_query($mysqli, $query);
header('Location:admin.php');
