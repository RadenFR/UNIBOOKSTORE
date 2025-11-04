<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>UNIBOOKSTORE</title>
		<link href="style.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
	</head>
	<body>
    <nav class="navtop">
    	<div>
    		<h1>UNIBOOKSTORE</h1>
    	</div>
    </nav>
	<form action="" method="get">
        <label for="search">Cari Nama Buku</label>
        <input type="text" name="search" id="">
        <input type="submit" value="Cari">
    </form>
<table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Buku</th>
                <th>Kategori</th>
                <th>Nama Buku</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include "koneksi.php";
            if (isset($_GET['search'])) {
                $cari = $_GET['search'];
                $Data = mysqli_query($mysqli, "SELECT * from tbuku where Nama_Buku like '%$cari%'");
            } else {
                $Data = mysqli_query($mysqli, "SELECT * from tbuku ");
            }
            $No = 1;
            while ($result = mysqli_fetch_array($Data)) {
                $ID_Buku = $result['ID_Buku'];
				$Kategori = $result['Kategori'];
                $Nama_Buku = $result['Nama_Buku'];
                $Harga = $result['Harga'];
                $Stok = $result['Stok'];
            ?>
                <tr>
                    <td><?php echo $No ?></td>
                    <td><?php echo $ID_Buku ?></td>
                    <td><?php echo $Kategori ?></td>
                    <td><?php echo $Nama_Buku ?></td>
                    <td><?php echo $Harga ?></td>
                    <td><?php echo $Stok ?></td>

                </tr>
        </tbody>
    <?php
                $No++;
            }
    ?>
    </table>
</body>