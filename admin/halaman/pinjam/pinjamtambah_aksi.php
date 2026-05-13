<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// AMBIL ROOT PROJECT
$root = dirname(__DIR__, 3);

// INCLUDE KONEKSI
include $root . "/koneksi.php";

// CEK TOMBOL
if (isset($_POST['tomboltambah'])) {

    // AMBIL DATA
    $petugas   = $_POST['petugas'];
    $siswa     = $_POST['siswa'];
    $buku      = $_POST['buku'];
    $created   = $_POST['created_at'];

    // QUERY INSERT
    $query = mysqli_query($conn, "
        INSERT INTO tbl_peminjaman
        (
            idpetugas,
            idsiswa,
            idbuku,
            created_at
        )
        VALUES
        (
            '$petugas',
            '$siswa',
            '$buku',
            '$created'
        )
    ");

    // CEK HASIL
    if ($query) {

        echo "
        <script>
            alert('Data peminjaman berhasil ditambahkan!');
            window.location='../../index.php?page=pinjam';
        </script>
        ";

    } else {

        echo "Query Error : <br>";
        echo mysqli_error($conn);

    }

} else {

    echo "Akses ditolak!";

}

?>