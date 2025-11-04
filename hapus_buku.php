<?php
include 'Koneksi.php';
$ID_Buku = $_GET['ID_Buku'];
$query = "DELETE FROM tbuku where ID_Buku='$ID_Buku'";
$cek2 = mysqli_query($mysqli, $query);
header('Location:admin.php');
