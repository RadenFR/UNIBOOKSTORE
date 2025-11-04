<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengadaan</title>
	<link href="style.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
</head>

<body>
   <nav class="navtop">
    	<div>
    		<h1>UNIBOOKSTORE</h1>
    	</div>
    </nav>
    <!--<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0"> !-->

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
            $Data = mysqli_query($mysqli, "SELECT * from tbuku inner join tpenerbit on tpenerbit.ID_Penerbit = tbuku.Penerbit order by stok asc");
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

</html>