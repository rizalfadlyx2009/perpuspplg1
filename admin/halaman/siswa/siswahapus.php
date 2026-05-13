<?php
include "../koneksi.php";

if (!isset($_GET['idsiswa'])) {
    die("ID tidak ada");
}

$idsiswa = (int)$_GET['idsiswa'];

$query = "DELETE FROM tbl_siswa WHERE idsiswa = $idsiswa";
$run = mysqli_query($conn, $query);

if (!$run) {
    die("Query gagal: " . mysqli_error($conn));
}

echo "DATA TERHAPUS";
?>