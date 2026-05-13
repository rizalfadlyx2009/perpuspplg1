<?php

include "../koneksi.php";

// QUERY SEMUA PETUGAS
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
    <title>Tambah Data Peminjaman</title>
</head>
<body>

<h3>Tambah Data Peminjaman</h3>

<h5>
    <a href="index.php?page=pinjam"><-- Kembali</a>
</h5>

<form action="halaman/pinjam/pinjamtambah_aksi.php" method="post">

<table border="1" cellpadding="10">

    <!-- PETUGAS -->
    <tr>
        <td>Petugas</td>
        <td>

            <select name="petugas" required>

                <?php
                while($row = mysqli_fetch_assoc($query_petugas)){
                ?>

                    <option value="<?php echo $row['idpetugas']; ?>">
                        <?php echo $row['namepetugas']; ?>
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

            <select name="siswa" required>

                <?php
                while($row = mysqli_fetch_assoc($query_siswa)){
                ?>

                    <option value="<?php echo $row['idsiswa']; ?>">
                        <?php echo $row['namasiswa']; ?>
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

            <select name="buku" required>

                <?php
                while($row = mysqli_fetch_assoc($query_buku)){
                ?>

                    <option value="<?php echo $row['idbuku']; ?>">
                        <?php echo $row['judul']; ?>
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
            <input type="datetime-local"
            name="created_at"
            required>
        </td>
    </tr>

    <!-- TOMBOL -->
    <tr>
        <td></td>
        <td>
            <input type="submit"
            name="tomboltambah"
            value="Tambah">
        </td>
    </tr>

</table>

</form>

</body>
</html>