<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>
</head>
<body>

   <h3>Tambah Data Siswa</h3>

<form action="halaman/siswa/siswatambah_aksi.php" method="post">
    <table>
        <tr>
            <td>NIS</td>
            <td><input type="text" name="nis"></td>
        </tr>
        <tr>
            <td>Nama Siswa</td>
            <td><input type="text" name="namasiswa"></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td><input type="text" name="kelas"></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><input type="text" name="alamat"></td>
        </tr>
        <tr>
            <td>No HP</td>
            <td><input type="text" name="hp"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="tomboltambah" value="Tambah"></td>
        </tr>
    </table>
</form>

</body>
</html>