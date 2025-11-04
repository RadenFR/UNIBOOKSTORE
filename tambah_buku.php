<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Tambah Buku</h2>
    <form action="proses_tambah_buku.php" method="post">
        <?php

        ?>
        <table>
            <tr>
                <td><label for="search">ID Buku</label></td>
                <td><input type="text" name="ID_Buku" id=""></td>
            </tr>
            <tr>
                <td> <label for="search">Kategori</label></td>
                <td><input type="text" name="Kategori" id=""></td>
            </tr>
            <tr>
                <td><label for="search">Nama Buku</label></td>
                <td><input type="text" name="Nama_Buku" id=""></td>
            </tr>
            <tr>
                <td><label for="search">Harga</label></td>
                <td><input type="number" name="Harga" id=""></td>
            </tr>
            <tr>
                <td><label for="search">Stok</label></td>
                <td><input type="number" name="Stok" id=""></td>
            </tr>
            <tr>
                <td><label for="search">Penerbit</label></td>
                <td><input type="text" name="Penerbit" id=""></td>
            </tr>
        </table>
        <input type="submit" value="submit">
    </form>
</body>

</html>