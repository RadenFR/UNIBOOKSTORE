<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Edit Buku</h2>
    <form action="update_buku.php" method="post">
        <?php
        include "koneksi.php";
        $ID_Buku = $_GET['ID_Buku'];
        $data = mysqli_query($mysqli, "SELECT * from tbuku where ID_Buku = '$ID_Buku'");
        while ($result = mysqli_fetch_array($data)) {
            $ID_Buku = $result['ID_Buku'];
            $Nama_Buku = $result['Nama_Buku'];
            $Kategori = $result['Kategori'];
            $Harga = $result['Harga'];
            $Stok = $result['Stok'];
            $Penerbit = $result['Penerbit'];
        }
        ?>
        <table>
            <tr>
                <td><label for="search">ID Buku</label></td>
                <td><input type="text" name="ID_Buku" id="" value="<?= $ID_Buku ?>" readonly></td>
            </tr>
            <tr>
                <td> <label for="search">Kategori</label></td>
                <td><input type="text" name="Kategori" id="" value="<?= $Kategori ?>"></td>
            </tr>
            <tr>
                <td><label for="search">Nama Buku</label></td>
                <td><input type="text" name="Nama_Buku" id="" value="<?= $Nama_Buku ?>"></td>
            </tr>
            <tr>
                <td><label for="search">Harga</label></td>
                <td><input type="text" name="Harga" id="" value="<?= $Harga ?>"></td>
            </tr>
            <tr>
                <td><label for="search">Stok</label></td>
                <td><input type="text" name="Stok" id="" value="<?= $Stok ?>"></td>
            </tr>
            <tr>
                <td><label for="search">Penerbit</label></td>
                <td><input type="text" name="Penerbit" id="" value="<?= $Penerbit ?>"></td>
            </tr>
        </table>
        <input type="submit" value="submit">
    </form>
</body>

</html>