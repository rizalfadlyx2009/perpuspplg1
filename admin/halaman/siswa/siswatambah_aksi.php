<?php
include "../../../koneksi.php";

if (isset($_POST['tomboltambah'])) {

    $nis = $_POST['nis'];
    $namasiswa = $_POST['namasiswa'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['hp'];

    $sql = "INSERT INTO tbl_siswa (nis, namasiswa, kelas, alamat, hp)
        VALUES ('$nis', '$namasiswa', '$kelas', '$alamat', '$hp')";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        header('Location: ../../index.php?page=siswa&pesan=berhasil');
        exit;
    } else {
        echo "ERROR: " . mysqli_error($conn);
    }
}
?>