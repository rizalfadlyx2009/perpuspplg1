<?php

// ROOT
$root = dirname(__DIR__, 3);

// KONEKSI
include $root . "/koneksi.php";

// AMBIL ID
$idpinjam = $_GET['idpinjam'];

// QUERY DATA PINJAM
$query = mysqli_query($conn, "
    SELECT * FROM tbl_peminjaman
    WHERE idpinjaman='$idpinjam'
");

// DATA
$data = mysqli_fetch_assoc($query);

// QUERY PETUGAS
$query_petugas = mysqli_query($conn, "
    SELECT * FROM tbl_petugas
");

// QUERY SISWA
$query_siswa = mysqli_query($conn, "
    SELECT * FROM tbl_siswa
");

// QUERY BUKU
$query_buku = mysqli_query($conn, "
    SELECT * FROM tbl_buku
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman</title>
</head>
<body>

<h3>Edit Data Peminjaman</h3>

<h5>
    <a href="index.php?page=pinjam"><-- Kembali</a>
</h5>

<form action="halaman/pinjam/pinjamubah_aksi.php" method="post">

<table border="1" cellpadding="10">

<input
type="hidden"
name="idpinjaman"
value="<?php echo $data['idpinjaman']; ?>"
>

<!-- PETUGAS -->
<tr>
    <td>Petugas</td>
    <td>

        <select name="petugas">

            <?php
            while($row = mysqli_fetch_assoc($query_petugas)){
            ?>

                <option
                value="<?php echo isset($row['idpetugas']) ? $row['idpetugas'] : ''; ?>"

                <?php
                if(
                    isset($row['idpetugas']) &&
                    $row['idpetugas'] == $data['idpetugas']
                ){
                    echo "selected";
                }
                ?>
                >

                <?php
                echo isset($row['namapetugas'])
                ? $row['namapetugas']
                : 'Petugas';
                ?>

                </option>

            <?php
            }
            ?>

        </select>

    </td>
</tr>

<!-- SISWA -->
<tr>
    <td>Nama Siswa</td>
    <td>

        <select name="siswa">

            <?php
            while($row = mysqli_fetch_assoc($query_siswa)){
            ?>

                <option
                value="<?php echo isset($row['idsiswa']) ? $row['idsiswa'] : ''; ?>"

                <?php
                if(
                    isset($row['idsiswa']) &&
                    $row['idsiswa'] == $data['idsiswa']
                ){
                    echo "selected";
                }
                ?>
                >

                <?php
                echo isset($row['namasiswa'])
                ? $row['namasiswa']
                : 'Siswa';
                ?>

                </option>

            <?php
            }
            ?>

        </select>

    </td>
</tr>

<!-- BUKU -->
<tr>
    <td>Buku</td>
    <td>

        <select name="buku">

            <?php
            while($row = mysqli_fetch_assoc($query_buku)){
            ?>

                <option
                value="<?php echo isset($row['idbuku']) ? $row['idbuku'] : ''; ?>"

                <?php
                if(
                    isset($row['idbuku']) &&
                    $row['idbuku'] == $data['idbuku']
                ){
                    echo "selected";
                }
                ?>
                >

                <?php
                echo isset($row['judul'])
                ? $row['judul']
                : 'Buku';
                ?>

                </option>

            <?php
            }
            ?>

        </select>

    </td>
</tr>

<!-- WAKTU -->
<tr>
    <td>Waktu Pinjam</td>
    <td>

        <input
        type="datetime-local"
        name="created_at"
        value="<?php echo $data['created_at']; ?>">

    </td>
</tr>

<!-- TOMBOL -->
<tr>
    <td></td>
    <td>

        <input
        type="submit"
        name="tombolubah"
        value="Simpan">

    </td>
</tr>

</table>

</form>

</body>
</html>