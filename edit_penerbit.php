<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Edit penerbit</h2>
    <form action="update_penerbit.php" method="post">
        <?php
        include "koneksi.php";
        $ID_Penerbit = $_GET['ID_Penerbit'];
        $data = mysqli_query($mysqli, "SELECT * from tpenerbit where ID_Penerbit = '$ID_Penerbit'");
        while ($result = mysqli_fetch_array($data)) {
            $ID_Penerbit = $result['ID_Penerbit'];
            $Nama = $result['Nama'];
            $Alamat = $result['Alamat'];
            $Kota = $result['Kota'];
            $Telepon = $result['Telepon'];
        }
        ?>
        <table>
            <tr>
                <td><label for="search">ID Penerbit</label></td>
                <td><input type="text" name="ID_Penerbit" id="" value="<?= $ID_Penerbit ?>"></td>
            </tr>
            <tr>
                <td><label for="search">Nama Penerbit</label></td>
                <td><input type="text" name="Nama" id="" value="<?= $Nama ?>"></td>
            </tr>
            <tr>
                <td> <label for=" search">Alamat</label></td>
                <td><input type="text" name="Alamat" id="" value="<?= $Alamat ?>"></td>
            </tr>
            <tr>
                <td><label for="search">Kota</label></td>
                <td><input type="text" name="Kota" id="" value="<?= $Kota ?>"></td>
            </tr>
            <tr>
                <td><label for="search">Telepon</label></td>
                <td><input type="text" name="Telepon" id="" value="<?= $Telepon ?>"></td>
            </tr>
        </table>
        <input type="submit" value="submit">
    </form>
</body>

</html>