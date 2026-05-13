<?php
include "../../../koneksi.php";

if (isset($_POST['tombolubah'])) {

    $idpinjam = $_POST['idpinjaman'];
     $namepetugas = $_POST['namepetugas'];
    $idbuku = $_POST['idbuku'];

    $sql = "UPDATE tbl_peminjaman SET 
            namepetugas ='$namepetugas'";
            idbuku  $idbuku'
            WHERE idpinjam $idpinjam'

      $query = mysqli_query($conn, $sql);


    if ($query) {
        header('Location: ../../index.php?page=pinjam');
    } else {
        echo "Gagal update peminjaman";
    }
}
?>