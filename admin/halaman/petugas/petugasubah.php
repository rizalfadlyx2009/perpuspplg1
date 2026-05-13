<?php
include "../koneksi.php";

$idpetugas = $_GET['idpetugas'];

$sql = "SELECT * FROM tbl_petugas WHERE idpetugas = $idpetugas";
$query = mysqli_query($conn, $sql); 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah petugas</title>
</head>
<body>
   
    <form action="halaman/petugas/petugasubah_aksi.php" method="post">
        <?php
        while($data = mysqli_fetch_assoc($query)) {
        ?>
        <table>
            <tr>
                <td>Name petugas</td>
                <td><input type="text" name="namepetugas" value="<?php echo $data['namepetugas'] ?>" readonly></td>
            </tr>
            <tr>
                <td>username</td>
                <td><input type="text" name="username" value="<?php echo $data['username'] ?>"></td>
            </tr>
            <tr>
                <td>no.hp</td>
                <td><input type="text" name="hp" value="<?php echo $data['hp'] ?>"></td>
            </tr>
            <tr>
                <td>password</td>
                <td><input type="text" name="password"></td>
            </tr>
            <tr>
                <td>confrim password</td>
                <td><input type="submit" name="cpass"></td>
            </tr>

        </table>
        <?php
        }
        ?>
    </form>
</body>
</html>