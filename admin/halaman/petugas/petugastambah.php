<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah petugas</title>
</head>
<body>
    <h3>Tambah petugas</h3>
    <form action="halaman/petugas/petugastambah_aksi.php" method="post">
    <table>
        <tr>
            <td>Name Petugas</td>
            <td><input type="text" name="namepetugas" placeholder="Masukan Name"></td>
        </tr>

        <tr>
            <td>Username</td>
            <td><input type="text" name="username" placeholder="Masukan username"></td>
        </tr>

        <tr>
            <td>No Hp</td>
            <td><input type="text" name="hp" placeholder="Masukan No HP"></td>
        </tr>

        <tr>
            <td>password</td>
            <td><input type="text" name="password" placeholder="Masukan password"></td>
        </tr>
        <tr>
            <td>confirm password</td>
            <td><input type="passowrd" name="confirmpassword" placeholder="Masukan password lagi"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="tomboltambah" value="Tambah"></td>
        </tr>
    </table>
</form>
</body>
</html>