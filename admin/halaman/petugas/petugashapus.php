<?php
include "../koneksi.php";

if (!isset($_GET['idpetugas'])) {
    die("ID tidak ada");
}

$idpetugas = (int)$_GET['idpetugas'];

$query = "DELETE FROM tbl_petugas WHERE idpetugas = $idpetugas";
$run = mysqli_query($conn, $query);

if (!$run) {
    die("Query gagal: " . mysqli_error($conn));
}

echo "DATA TERHAPUS";
?>