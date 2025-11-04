<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
	<link href="style.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
</head>

<body>
    <nav class="navtop">
    	<div>
    		<h1>ADMIN</h1>
    	</div>
    </nav>
    <!--<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">!-->
    <a href="tambah_buku.php" type="button" class="btn btn-info my-2">
        Tambah Buku
    </a>
    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Buku</th>
                <th>Kategori</th>
                <th>Nama Buku</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Action</th>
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
                $Nama_Buku = $result['Nama_Buku'];
                $Kategori = $result['Kategori'];
                $Harga = $result['Harga'];
                $Stok = $result['Stok'];
				$Penerbit = $result['Penerbit'];
            ?>
                <tr>
                    <td><?php echo $No ?></td>
                    <td><?php echo $ID_Buku ?></td>
                    <td><?php echo $Kategori ?></td>
                    <td><?php echo $Nama_Buku ?></td>
                    <td><?php echo $Harga ?></td>
                    <td><?php echo $Stok ?></td>
                    <td>
                        <a href="edit_buku.php?ID_Buku=<?= $ID_Buku ?>" type="button" class="btn btn-info my-2">
                            Edit
                        </a>
                        <a href="hapus_buku.php?ID_Buku=<?= $ID_Buku ?>" onclick="return confirm('Yakin Hapus?')" type="button" class="btn btn-info my-2">
                            Hapus
                        </a>
                    </td>

                </tr>
        </tbody>
    <?php
                $No++;
            }
    ?>
    </table>

    <br><br><br>
    <a href="tambah_penerbit.php" type="button" class="btn btn-info my-2">
        Tambah Penerbit
    </a>
    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Penerbit</th>
                <th>Alamat</th>
                <th>No Telp</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include "koneksi.php";
            if (isset($_GET['search'])) {
                $cari = $_GET['search'];
                $Data = mysqli_query($mysqli, "SELECT * from tpenerbit where Nama like '%$cari%'");
            } else {
                $Data = mysqli_query($mysqli, "SELECT * from tpenerbit ");
            }
            $No = 1;
            while ($result = mysqli_fetch_array($Data)) {
                $ID_Penerbit = $result['ID_Penerbit'];
                $Nama = $result['Nama'];
                $Alamat = $result['Alamat'];
				$Kota = $result['Kota'];
                $Telepon = $result['Telepon'];
            ?>
                <tr>
                    <td><?php echo $No ?></td>
                    <td><?php echo $Nama ?></td>
                    <td><?php echo $Alamat ?></td>
					<td><?php echo $Kota ?></td>
                    <td><?php echo $Telepon ?></td>
                    <td>
                        <a href="edit_penerbit.php?ID_Penerbit=<?= $ID_Penerbit ?>" type="button" class="btn btn-info my-2">
                            Edit
                        </a>
                        <a href="hapus_penerbit.php?ID_Penerbit=<?= $ID_Penerbit ?>" onclick="return confirm('Yakin Hapus?')" type="button" class="btn btn-info my-2">
                            Hapus
                        </a>
                    </td>

                </tr>
        </tbody>
    <?php
                $No++;
            }
    ?>
    </table>
</body>

</html>
<?php
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'delete_buku') {
        $ID_Buku = $_GET['ID_Buku'];
        $query = "DELETE FROM tbuku where ID_Buku='$ID_Buku'";
        $cek2 = mysqli_query($mysqli, $query);
    }
}

?>