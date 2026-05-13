<?php
include __DIR__ . "/../../../koneksi.php";

// CEK ID
if (!isset($_GET['idpinjam'])) {
    die("ID tidak ada");
}

$idpinjam = $_GET['idpinjam'];

$cek = mysqli_query($conn, "SELECT * FROM tbl_peminjaman WHERE idpinjaman='$idpinjam'");

if (!$cek) {
    die(mysqli_error($conn));
}

if (mysqli_num_rows($cek) == 0) {
    die("Data tidak ditemukan");
}

// HAPUS DATA
$hapus = mysqli_query($conn, "DELETE FROM tbl_peminjaman WHERE idpinjaman='$idpinjam'");

if ($hapus) {
    // balik ke halaman pinjam
    echo "<script>
        alert('Data berhasil dihapus');
        window.location.href='pinjam.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data');
        window.location.href='pinjam.php';
    </script>";
}
?>