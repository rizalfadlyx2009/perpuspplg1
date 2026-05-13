<?php
include "../koneksi.php";

$idsiswa = $_GET['idsiswa'];

$sql = "SELECT * FROM tbl_siswa WHERE idsiswa = $idsiswa";
$query = mysqli_query($conn, $sql); 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Siswa</title>
</head>
<body>
    <h3>Edit Siswa</h3>
    <form action="halaman/siswa/siswaubah_aksi.php" method="post">
        <?php
        while($data = mysqli_fetch_assoc($query)) {
        ?>
        <input type="hidden" name="idsiswa" value="<?php echo $data['idsiswa'] ?>">
        <table>
            <tr>
                <td>Nis</td>
                <td><input type="text" name="nis" value="<?php echo $data['nis'] ?>" readonly></td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                <td><input type="text" name="namasiswa" value="<?php echo $data['namasiswa'] ?>"></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="text" name="kelas" value="<?php echo $data['kelas'] ?>"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $data['alamat'] ?>"></td>
            </tr>
            <tr>
                <td>No. Hp</td>
                <td><input type="text" name="hp" value="<?php echo $data['hp'] ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tombolubah" value="Perbarui"></td>
            </tr>

        </table>
        <?php
        }
        ?>
    </form>
</body>
</html>